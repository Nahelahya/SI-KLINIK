<?php

namespace Tests\Feature;

use App\Models\Doctor;
use App\Models\Medicine;
use App\Models\Patient;
use App\Models\Prescription;
use App\Models\PrescriptionDetail;
use App\Models\Service;
use App\Models\Transaction;
use App\Models\TransactionDetail;
use App\Models\Visit;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ClinicalFlowTest extends TestCase
{
    use RefreshDatabase;

    public function test_full_clinical_flow_from_registration_to_receipt(): void
    {
        $petugas = $this->userWithRole('Petugas', 'petugas_flow');
        $dokterUser = $this->userWithRole('Dokter', 'dokter_flow');
        $doctor = Doctor::factory()->create(['user_id' => $dokterUser->user_id]);
        $service = Service::factory()->create(['price' => 80000]);
        $medicine = Medicine::factory()->create(['price' => 10000, 'stock' => 10]);

        // 1. Petugas mendaftarkan pasien baru dan membuat kunjungan.
        $this->actingAs($petugas);
        $this->post(route('pendaftaran.pasien.store'), [
            'nik' => '3271010101010001',
            'name' => 'Pasien Alur',
            'gender' => 'L',
        ])->assertRedirect();

        $patient = Patient::where('nik', '3271010101010001')->firstOrFail();
        $this->get(route('pendaftaran.kunjungan', $patient))->assertOk();

        $this->post(route('pendaftaran.kunjungan.store', $patient), [
            'doctor_id' => $doctor->doctor_id,
            'service_id' => $service->service_id,
            'visit_date' => now()->toDateString(),
        ])->assertRedirect();

        $visit = Visit::firstOrFail();
        $this->assertSame('KJ-'.now()->format('Ymd').'-001', $visit->visit_number);
        $this->assertSame(Visit::MENUNGGU_PEMERIKSAAN, $visit->visit_status);
        $this->assertSame($petugas->user_id, $visit->user_id);

        // 2. Dokter memeriksa dan memberi resep.
        $this->actingAs($dokterUser);
        $this->get(route('pemeriksaan.edit', $visit))->assertOk();
        $this->put(route('pemeriksaan.update', $visit), [
            'complaint' => 'Demam dan batuk',
            'diagnosis' => 'ISPA',
            'examination_result' => 'Suhu 38 C',
            'treatment' => 'Istirahat cukup',
            'items' => [
                [
                    'medicine_id' => $medicine->medicine_id,
                    'quantity' => 3,
                    'dosage' => '3x1 sehari',
                ],
            ],
        ])->assertRedirect(route('pemeriksaan.index'));

        $this->assertDatabaseHas('examinations', [
            'visit_id' => $visit->visit_id,
            'diagnosis' => 'ISPA',
        ]);
        $this->assertDatabaseHas('prescription_details', [
            'medicine_id' => $medicine->medicine_id,
            'quantity' => 3,
        ]);
        $this->assertSame(Visit::MENUNGGU_PEMBAYARAN, $visit->fresh()->visit_status);
        $this->assertSame(110000.0, $visit->fresh()->totalBill());

        // 3. Petugas memproses pembayaran.
        $this->actingAs($petugas);
        $this->get(route('transaksi.bayar', $visit))->assertOk()->assertSee('110.000');
        $this->post(route('transaksi.store', $visit), [
            'payment_method' => Transaction::TUNAI,
            'amount_paid' => 120000,
        ])->assertRedirect();

        $transaction = Transaction::firstOrFail();
        $this->assertSame('TR-0001', $transaction->transaction_number);
        $this->assertSame(110000.0, $transaction->total);
        $this->assertSame(120000.0, $transaction->amount_paid);
        $this->assertSame(10000.0, $transaction->change_amount);
        $this->assertSame(Transaction::LUNAS, $transaction->payment_status);
        $this->assertSame(Visit::LUNAS, $visit->fresh()->visit_status);
        $this->assertSame(7, $medicine->fresh()->stock);
        $this->assertDatabaseCount('transaction_details', 2);
        $this->assertDatabaseHas('transaction_details', [
            'transaction_id' => $transaction->transaction_id,
            'item_type' => TransactionDetail::ITEM_MEDICINE,
            'item_name' => $medicine->medicine_name,
            'subtotal' => 30000,
        ]);

        $this->get(route('transaksi.struk', $transaction))
            ->assertOk()
            ->assertSee($transaction->transaction_number)
            ->assertSee('Bukti Pembayaran');
    }

    public function test_payment_rejects_insufficient_amount(): void
    {
        $visit = Visit::factory()->create([
            'visit_status' => Visit::MENUNGGU_PEMBAYARAN,
            'service_id' => Service::factory()->create(['price' => 50000])->service_id,
        ]);
        $petugas = $this->userWithRole('Petugas', 'petugas_kurang');
        $this->actingAs($petugas);

        $this->from(route('transaksi.bayar', $visit))
            ->post(route('transaksi.store', $visit), [
                'payment_method' => Transaction::TUNAI,
                'amount_paid' => 40000,
            ])->assertSessionHasErrors('amount_paid');

        $this->assertDatabaseCount('transactions', 0);
        $this->assertSame(Visit::MENUNGGU_PEMBAYARAN, $visit->fresh()->visit_status);
    }

    public function test_payment_rejects_when_medicine_stock_fell_short(): void
    {
        $medicine = Medicine::factory()->create(['price' => 10000, 'stock' => 10]);
        $service = Service::factory()->create(['price' => 50000]);
        $visit = Visit::factory()->create([
            'visit_status' => Visit::MENUNGGU_PEMBAYARAN,
            'service_id' => $service->service_id,
        ]);
        $prescription = Prescription::create([
            'visit_id' => $visit->visit_id,
            'doctor_id' => $visit->doctor_id,
            'prescription_date' => now()->toDateString(),
        ]);
        PrescriptionDetail::create([
            'prescription_id' => $prescription->prescription_id,
            'medicine_id' => $medicine->medicine_id,
            'quantity' => 4,
            'dosage' => '2x1',
        ]);
        $medicine->update(['stock' => 2]);

        $this->actingAs($this->userWithRole('Petugas', 'petugas_stok'));
        $this->from(route('transaksi.bayar', $visit))
            ->post(route('transaksi.store', $visit), [
                'payment_method' => Transaction::QRIS,
                'amount_paid' => 90000,
            ])->assertSessionHasErrors('stock');

        $this->assertDatabaseCount('transactions', 0);
        $this->assertSame(2, $medicine->fresh()->stock);
    }

    public function test_examination_rejects_prescription_exceeding_stock(): void
    {
        $visit = Visit::factory()->create(['visit_status' => Visit::MENUNGGU_PEMERIKSAAN]);
        $medicine = Medicine::factory()->create(['stock' => 2]);

        $this->actingAs($this->userWithRole('Admin', 'admin_exam'));
        $this->put(route('pemeriksaan.update', $visit), [
            'complaint' => 'Sakit',
            'diagnosis' => 'Flu',
            'items' => [
                ['medicine_id' => $medicine->medicine_id, 'quantity' => 5, 'dosage' => '2x1'],
            ],
        ])->assertSessionHasErrors('items');

        $this->assertDatabaseCount('examinations', 0);
    }

    public function test_paid_visit_cannot_be_edited_or_examined(): void
    {
        $visit = Visit::factory()->create(['visit_status' => Visit::LUNAS]);

        $this->actingAs($this->userWithRole('Admin', 'admin_lock'));

        $this->get(route('kunjungan.edit', $visit))->assertRedirect(route('kunjungan.show', $visit));
        $this->put(route('kunjungan.update', $visit), [
            'doctor_id' => $visit->doctor_id,
            'service_id' => $visit->service_id,
            'visit_date' => now()->toDateString(),
        ])->assertSessionHas('error');
        $this->get(route('pemeriksaan.edit', $visit))->assertRedirect(route('pemeriksaan.index'));
    }

    public function test_non_cash_payment_ignores_amount_paid_and_sets_exact_change(): void
    {
        $service = Service::factory()->create(['price' => 75000]);
        $visit = Visit::factory()->create([
            'visit_status' => Visit::MENUNGGU_PEMBAYARAN,
            'service_id' => $service->service_id,
        ]);

        $this->actingAs($this->userWithRole('Petugas', 'petugas_qris'));
        $this->post(route('transaksi.store', $visit), [
            'payment_method' => Transaction::TRANSFER,
            'amount_paid' => 999999,
        ])->assertRedirect();

        $transaction = Transaction::firstOrFail();
        $this->assertSame(75000.0, $transaction->amount_paid);
        $this->assertSame(0.0, $transaction->change_amount);
    }
}
