<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use App\Models\Visit;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Validation\Rule;

class ReportController extends Controller
{
    public function index(Request $request): View
    {
        $filters = $this->parseFilters($request);
        $summary = $this->summary($filters);
        $rows = $this->reportQuery($filters)->paginate(15)->withQueryString();

        return view('laporan.index', compact('filters', 'summary', 'rows'));
    }

    public function pdf(Request $request): Response
    {
        $filters = $this->parseFilters($request);
        $summary = $this->summary($filters);
        $rows = $this->reportQuery($filters)->get();

        $filename = 'laporan-'.$filters['jenis'].'-'.$filters['mode'].'-'.now()->format('Ymd').'.pdf';

        return Pdf::loadView('laporan.pdf', compact('filters', 'summary', 'rows'))
            ->setPaper('a4', 'landscape')
            ->stream($filename);
    }

    /**
     * @return array{jenis: string, mode: string, tanggal: string, bulan: int, tahun: int, dari: string, sampai: string, label: string}
     */
    private function parseFilters(Request $request): array
    {
        $validated = $request->validate([
            'jenis' => ['sometimes', Rule::in(['transaksi', 'kunjungan'])],
            'mode' => ['sometimes', Rule::in(['harian', 'bulanan', 'tahunan', 'rentang'])],
            'tanggal' => ['nullable', 'date', 'required_if:mode,harian'],
            'bulan' => ['nullable', 'integer', 'between:1,12', 'required_if:mode,bulanan'],
            'tahun' => ['nullable', 'integer', 'between:2000,2100', 'required_if:mode,bulanan', 'required_if:mode,tahunan'],
            'dari' => ['nullable', 'date', 'required_if:mode,rentang'],
            'sampai' => ['nullable', 'date', 'required_if:mode,rentang', 'after_or_equal:dari'],
        ]);

        $jenis = $validated['jenis'] ?? 'transaksi';
        $mode = $validated['mode'] ?? 'bulanan';
        $tanggal = $validated['tanggal'] ?? now()->toDateString();
        $bulan = (int) ($validated['bulan'] ?? now()->month);
        $tahun = (int) ($validated['tahun'] ?? now()->year);
        $dari = $validated['dari'] ?? now()->startOfMonth()->toDateString();
        $sampai = $validated['sampai'] ?? now()->toDateString();

        if ($dari > $sampai) {
            [$dari, $sampai] = [$sampai, $dari];
        }

        $monthNames = [
            'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
            'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember',
        ];

        $label = match ($mode) {
            'harian' => 'Tanggal '.date('d/m/Y', strtotime($tanggal)),
            'bulanan' => $monthNames[$bulan - 1].' '.$tahun,
            'tahunan' => 'Tahun '.$tahun,
            default => date('d/m/Y', strtotime($dari)).' - '.date('d/m/Y', strtotime($sampai)),
        };

        return compact('jenis', 'mode', 'tanggal', 'bulan', 'tahun', 'dari', 'sampai', 'label');
    }

    /**
     * @param  array<string, mixed>  $filters
     */
    private function applyPeriod(Builder $query, string $column, array $filters): void
    {
        match ($filters['mode']) {
            'harian' => $query->whereDate($column, $filters['tanggal']),
            'bulanan' => $query->whereYear($column, $filters['tahun'])->whereMonth($column, $filters['bulan']),
            'tahunan' => $query->whereYear($column, $filters['tahun']),
            default => $query->whereDate($column, '>=', $filters['dari'])
                ->whereDate($column, '<=', $filters['sampai']),
        };
    }

    /**
     * @param  array<string, mixed>  $filters
     * @return array{total_kunjungan: int, total_pendapatan: float, transaksi_lunas: int}
     */
    private function summary(array $filters): array
    {
        $visits = Visit::query();
        $this->applyPeriod($visits, 'visit_date', $filters);

        $transactions = Transaction::where('payment_status', Transaction::LUNAS);
        $this->applyPeriod($transactions, 'transaction_date', $filters);

        return [
            'total_kunjungan' => $visits->count(),
            'total_pendapatan' => round((float) (clone $transactions)->sum('total'), 2),
            'transaksi_lunas' => $transactions->count(),
        ];
    }

    /**
     * @param  array<string, mixed>  $filters
     */
    private function reportQuery(array $filters): Builder
    {
        if ($filters['jenis'] === 'kunjungan') {
            $query = Visit::with(['patient', 'doctor', 'service', 'prescription.details.medicine', 'transaction']);
            $this->applyPeriod($query, 'visit_date', $filters);

            return $query->orderByDesc('visit_date')->orderByDesc('visit_id');
        }

        $query = Transaction::with(['visit.patient', 'visit.doctor', 'cashier', 'details']);
        $this->applyPeriod($query, 'transaction_date', $filters);

        return $query->orderByDesc('transaction_date')->orderByDesc('transaction_id');
    }
}
