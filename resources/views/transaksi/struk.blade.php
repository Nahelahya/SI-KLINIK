<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bukti Pembayaran {{ $transaction->transaction_number }} — SI Klinik</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-slate-100 py-8">
    <div class="no-print mx-auto mb-4 flex max-w-lg items-center justify-between gap-3">
        <a href="{{ route('transaksi.index') }}" class="text-sm font-medium text-teal-700 hover:underline">← Kembali ke Transaksi</a>
        <button type="button" onclick="window.print()" class="rounded-lg bg-teal-600 px-4 py-2 text-sm font-semibold text-white hover:bg-teal-700">Cetak Bukti</button>
    </div>

    <div class="print-full mx-auto max-w-lg rounded-xl border border-slate-200 bg-white p-8 shadow-sm">
        <div class="border-b border-dashed border-slate-300 pb-5 text-center">
            <div class="text-2xl font-bold tracking-wide text-slate-900">SI KLINIK</div>
            <p class="mt-1 text-xs text-slate-500">Bukti Pembayaran / Struk Transaksi</p>
        </div>

        <div class="mt-5 space-y-1.5 text-sm">
            <div class="flex justify-between"><span class="text-slate-500">No. Transaksi</span><span class="font-mono font-semibold text-slate-900">{{ $transaction->transaction_number }}</span></div>
            <div class="flex justify-between"><span class="text-slate-500">No. Kunjungan</span><span class="font-mono text-slate-800">{{ $transaction->visit?->visit_number }}</span></div>
            <div class="flex justify-between"><span class="text-slate-500">Tanggal</span><span class="text-slate-800">{{ $transaction->transaction_date->translatedFormat('d F Y H:i') }}</span></div>
            <div class="flex justify-between"><span class="text-slate-500">Pasien</span><span class="font-medium text-slate-900">{{ $transaction->visit?->patient?->name }}</span></div>
            <div class="flex justify-between"><span class="text-slate-500">Dokter</span><span class="text-slate-800">{{ $transaction->visit?->doctor?->doctor_name }}</span></div>
            <div class="flex justify-between"><span class="text-slate-500">Kasir</span><span class="text-slate-800">{{ $transaction->cashier?->name }}</span></div>
            <div class="flex justify-between"><span class="text-slate-500">Metode Bayar</span><span class="text-slate-800">{{ $transaction->payment_method }}</span></div>
        </div>

        <div class="mt-6 border-t border-dashed border-slate-300 pt-5">
            <div class="mb-3 text-xs font-semibold uppercase tracking-wide text-slate-500">Rincian Tagihan</div>
            <table class="w-full text-left text-sm">
                <thead class="border-b border-slate-200 text-xs text-slate-500">
                    <tr><th class="py-2">Item</th><th class="py-2 text-center">Qty</th><th class="py-2 text-right">Subtotal</th></tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @foreach ($transaction->details as $detail)
                        <tr>
                            <td class="py-2.5">
                                <div class="font-medium text-slate-900">{{ $detail->item_name }}</div>
                                <div class="text-xs text-slate-500"><x-rp :amount="$detail->price" /></div>
                            </td>
                            <td class="py-2.5 text-center text-slate-600">{{ $detail->quantity }}</td>
                            <td class="py-2.5 text-right font-medium text-slate-900"><x-rp :amount="$detail->subtotal" /></td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="mt-5 space-y-2 border-t border-dashed border-slate-300 pt-5 text-sm">
            <div class="flex justify-between"><span class="text-slate-600">Total Tagihan</span><span class="font-semibold text-slate-900"><x-rp :amount="$transaction->total" /></span></div>
            <div class="flex justify-between"><span class="text-slate-600">Jumlah Bayar</span><span class="text-slate-900"><x-rp :amount="$transaction->amount_paid" /></span></div>
            <div class="flex justify-between text-base font-bold text-teal-700"><span>Kembalian</span><span><x-rp :amount="$transaction->change_amount" /></span></div>
        </div>

        <div class="mt-6 border-t border-slate-200 pt-4 text-center text-xs text-slate-500">
            Status: <span class="font-semibold text-emerald-700">{{ $transaction->payment_status }}</span><br>
            Terima kasih atas kunjungan Anda.
        </div>
    </div>
</body>
</html>
