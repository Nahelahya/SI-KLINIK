<?php

namespace Tests\Feature;

use App\Models\Transaction;
use App\Models\Visit;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ReportTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->actingAs($this->userWithRole('Pimpinan', 'pimpinan_laporan'));
    }

    public function test_daily_report_filters_visits_and_transactions(): void
    {
        $today = now()->toDateString();
        $yesterday = now()->subDay()->toDateString();

        $visitToday = Visit::factory()->create([
            'visit_date' => $today,
            'visit_status' => Visit::LUNAS,
        ]);
        $visitYesterday = Visit::factory()->create(['visit_date' => $yesterday, 'visit_status' => Visit::LUNAS]);

        Transaction::create([
            'transaction_number' => 'TR-0001',
            'visit_id' => $visitToday->visit_id,
            'user_id' => auth()->id(),
            'transaction_date' => $today,
            'total' => 100000,
            'amount_paid' => 100000,
            'change_amount' => 0,
            'payment_method' => Transaction::TUNAI,
            'payment_status' => Transaction::LUNAS,
        ]);
        Transaction::create([
            'transaction_number' => 'TR-0002',
            'visit_id' => $visitYesterday->visit_id,
            'user_id' => auth()->id(),
            'transaction_date' => $yesterday,
            'total' => 250000,
            'amount_paid' => 250000,
            'change_amount' => 0,
            'payment_method' => Transaction::QRIS,
            'payment_status' => Transaction::LUNAS,
        ]);

        $response = $this->get(route('laporan.index', [
            'jenis' => 'transaksi',
            'mode' => 'harian',
            'tanggal' => $today,
        ]))->assertOk();

        $response->assertSee('TR-0001')->assertDontSee('TR-0002')->assertSee('100.000');
        $response->assertViewHas('summary', fn (array $summary): bool => $summary['total_kunjungan'] === 1
            && $summary['transaksi_lunas'] === 1
            && $summary['total_pendapatan'] === 100000.0);
    }

    public function test_monthly_and_yearly_and_range_filters(): void
    {
        $dateInMonth = now()->startOfMonth()->addDays(2)->toDateString();
        $otherMonth = now()->subMonths(2)->startOfMonth()->toDateString();

        Visit::factory()->create(['visit_date' => $dateInMonth, 'visit_status' => Visit::MENUNGGU_PEMERIKSAAN]);
        Visit::factory()->create(['visit_date' => $otherMonth, 'visit_status' => Visit::MENUNGGU_PEMERIKSAAN]);

        $this->get(route('laporan.index', [
            'jenis' => 'kunjungan',
            'mode' => 'bulanan',
            'bulan' => now()->month,
            'tahun' => now()->year,
        ]))->assertOk()->assertViewHas('summary', fn (array $summary): bool => $summary['total_kunjungan'] === 1);

        $this->get(route('laporan.index', [
            'jenis' => 'kunjungan',
            'mode' => 'tahunan',
            'tahun' => now()->year,
        ]))->assertOk()->assertViewHas('summary', fn (array $summary): bool => $summary['total_kunjungan'] === 2);

        $this->get(route('laporan.index', [
            'jenis' => 'kunjungan',
            'mode' => 'rentang',
            'dari' => $otherMonth,
            'sampai' => $dateInMonth,
        ]))->assertOk()->assertViewHas('summary', fn (array $summary): bool => $summary['total_kunjungan'] === 2);
    }

    public function test_invalid_filter_values_are_rejected(): void
    {
        $this->get(route('laporan.index', ['mode' => 'bulanan', 'bulan' => 15]))
            ->assertSessionHasErrors('bulan');

        $this->get(route('laporan.index', ['mode' => 'rentang', 'dari' => '2026-05-10', 'sampai' => '2026-05-01']))
            ->assertSessionHasErrors('sampai');
    }

    public function test_pdf_can_be_downloaded_for_filtered_period(): void
    {
        $today = now()->toDateString();
        $visit = Visit::factory()->create(['visit_date' => $today, 'visit_status' => Visit::LUNAS]);
        Transaction::create([
            'transaction_number' => 'TR-0042',
            'visit_id' => $visit->visit_id,
            'user_id' => auth()->id(),
            'transaction_date' => $today,
            'total' => 150000,
            'amount_paid' => 150000,
            'change_amount' => 0,
            'payment_method' => Transaction::TUNAI,
            'payment_status' => Transaction::LUNAS,
        ]);

        $response = $this->get(route('laporan.pdf', [
            'jenis' => 'transaksi',
            'mode' => 'harian',
            'tanggal' => $today,
        ]));

        $response->assertOk();
        $this->assertStringContainsString('pdf', (string) $response->headers->get('content-type'));
        $this->assertStringStartsWith('%PDF', $response->getContent());
    }
}
