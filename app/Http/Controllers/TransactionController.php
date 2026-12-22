<?php

namespace App\Http\Controllers;

use App\Http\Requests\StorePaymentRequest;
use App\Models\Transaction;
use App\Models\Visit;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class TransactionController extends Controller
{
    public function index(Request $request): View
    {
        $tab = (string) $request->query('tab', 'menunggu') === 'riwayat' ? 'riwayat' : 'menunggu';
        $search = trim((string) $request->query('q', ''));

        if ($tab === 'riwayat') {
            $transactions = Transaction::with(['visit.patient', 'visit.doctor', 'cashier'])
                ->when($search !== '', function ($query) use ($search): void {
                    $query->where(fn ($q) => $q->where('transaction_number', 'like', '%'.$search.'%')
                        ->orWhereHas('visit', fn ($v) => $v->where('visit_number', 'like', '%'.$search.'%')
                            ->orWhereHas('patient', fn ($p) => $p->where('name', 'like', '%'.$search.'%'))));
                })
                ->orderByDesc('transaction_date')
                ->orderByDesc('transaction_id')
                ->paginate(10)
                ->withQueryString();

            return view('transaksi.index', compact('transactions', 'tab', 'search'));
        }

        $visits = Visit::with(['patient', 'doctor', 'service', 'prescription.details.medicine'])
            ->where('visit_status', Visit::MENUNGGU_PEMBAYARAN)
            ->when($search !== '', function ($query) use ($search): void {
                $query->where(fn ($q) => $q->where('visit_number', 'like', '%'.$search.'%')
                    ->orWhereHas('patient', fn ($p) => $p->where('name', 'like', '%'.$search.'%')
                        ->orWhere('nik', 'like', '%'.$search.'%')));
            })
            ->orderBy('visit_date')
            ->orderBy('visit_id')
            ->paginate(10)
            ->withQueryString();

        $selectedId = (int) $request->query('visit', 0);
        $selectedVisit = $selectedId > 0
            ? $visits->getCollection()->firstWhere('visit_id', $selectedId)
            : null;
        $selectedVisit ??= $visits->first();

        return view('transaksi.index', compact('visits', 'selectedVisit', 'tab', 'search'));
    }

    public function createPayment(Visit $visit): View|RedirectResponse
    {
        if ($visit->visit_status !== Visit::MENUNGGU_PEMBAYARAN || $visit->transaction !== null) {
            return redirect()->route('transaksi.index')->with('error', 'Kunjungan ini tidak menunggu pembayaran.');
        }

        $visit->load([
            'patient',
            'doctor',
            'service',
            'examination',
            'prescription.details.medicine',
        ]);

        $items = $visit->billItems();
        $total = $visit->totalBill();

        return view('transaksi.bayar', compact('visit', 'items', 'total'));
    }

    public function store(StorePaymentRequest $request, Visit $visit): RedirectResponse
    {
        $data = $request->validated();

        $transaction = Transaction::prosesPembayaran(
            $visit,
            auth()->user(),
            $data['payment_method'],
            (float) $data['amount_paid']
        );

        return redirect()->route('transaksi.struk', $transaction)
            ->with('success', 'Pembayaran berhasil disimpan.');
    }

    public function receipt(Transaction $transaction): View
    {
        $transaction->load(['visit.patient', 'visit.doctor', 'visit.service', 'cashier', 'details']);

        return view('transaksi.struk', compact('transaction'));
    }
}
