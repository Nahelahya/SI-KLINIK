@extends('layouts.app')

@section('title', 'Form Pembayaran')

@section('content')
    <div class="mx-auto max-w-4xl space-y-5">
        <a href="{{ route('transaksi.index') }}" class="inline-flex text-sm font-medium text-teal-700 hover:underline">← Kembali ke Transaksi</a>

        <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
            <div class="flex flex-wrap items-center justify-between gap-2">
                <div>
                    <h2 class="text-lg font-semibold text-slate-900">Pembayaran {{ $visit->visit_number }}</h2>
                    <p class="mt-1 text-sm text-slate-500">{{ $visit->patient?->name }} · {{ $visit->doctor?->doctor_name }} · {{ $visit->service?->service_name }}</p>
                </div>
                <x-status-badge :status="$visit->visit_status" />
            </div>
        </div>

        <div class="grid gap-6 lg:grid-cols-5">
            <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm lg:col-span-3">
                <h3 class="mb-4 text-base font-semibold text-slate-900">Rincian Tagihan</h3>
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-sm">
                        <thead class="bg-slate-50 text-xs uppercase text-slate-500">
                            <tr><th class="px-3 py-2">Item</th><th class="px-3 py-2">Jumlah</th><th class="px-3 py-2 text-right">Subtotal</th></tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @foreach ($items as $item)
                                <tr>
                                    <td class="px-3 py-2.5">
                                        <div class="font-medium text-slate-900">{{ $item['item_name'] }}</div>
                                        <div class="text-xs text-slate-500"><x-rp :amount="$item['price']" /> / {{ $item['unit'] }}</div>
                                    </td>
                                    <td class="px-3 py-2.5 text-slate-600">{{ $item['quantity'] }} {{ $item['unit'] }}</td>
                                    <td class="px-3 py-2.5 text-right font-medium text-slate-900"><x-rp :amount="$item['subtotal']" /></td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <div class="mt-4 flex items-center justify-between border-t border-slate-200 pt-4">
                    <span class="text-sm font-semibold text-slate-700">Total Tagihan</span>
                    <span class="text-2xl font-bold text-teal-700" id="total-bill" data-total="{{ $total }}"><x-rp :amount="$total" /></span>
                </div>
            </div>

            <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm lg:col-span-2">
                <h3 class="mb-4 text-base font-semibold text-slate-900">Metode Pembayaran</h3>
                <form method="POST" action="{{ route('transaksi.store', $visit) }}" class="space-y-5">
                    @csrf

                    <x-field label="Metode Pembayaran" name="payment_method" :required="true">
                        <select name="payment_method" id="payment-method" required class="w-full rounded-lg border border-slate-300 bg-white px-3.5 py-2.5 text-sm outline-none focus:border-teal-500 focus:ring-2 focus:ring-teal-500/20">
                            @foreach ([\App\Models\Transaction::TUNAI, \App\Models\Transaction::TRANSFER, \App\Models\Transaction::QRIS] as $method)
                                <option value="{{ $method }}" @selected(old('payment_method') === $method)>{{ $method }}</option>
                            @endforeach
                        </select>
                    </x-field>

                    <x-field label="Jumlah Bayar (Rp)" name="amount_paid" :required="true" hint="Untuk Transfer/QRIS otomatis sesuai total tagihan">
                        <input type="number" name="amount_paid" id="amount-paid" value="{{ old('amount_paid', $total) }}" required min="0" step="100"
                            class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm outline-none focus:border-teal-500 focus:ring-2 focus:ring-teal-500/20">
                    </x-field>

                    <div class="rounded-lg bg-slate-50 p-4 text-sm">
                        <div class="flex justify-between text-slate-600"><span>Total</span><span><x-rp :amount="$total" /></span></div>
                        <div class="mt-2 flex justify-between font-semibold text-slate-900"><span>Kembalian</span><span id="change-display"><x-rp :amount="max(0, (float) old('amount_paid', $total) - $total)" /></span></div>
                    </div>

                    <button type="submit" class="w-full rounded-lg bg-teal-600 px-4 py-2.5 text-sm font-semibold text-white hover:bg-teal-700">Simpan Pembayaran &amp; Cetak Bukti</button>
                </form>
            </div>
        </div>
    </div>

    @push('scripts')
        <script>
            const methodSelect = document.getElementById('payment-method');
            const amountInput = document.getElementById('amount-paid');
            const total = Number(document.getElementById('total-bill').dataset.total ?? 0);
            const changeDisplay = document.getElementById('change-display');
            const formatRp = (value) => 'Rp ' + Math.max(0, value).toLocaleString('id-ID');

            const syncPayment = () => {
                const isCash = methodSelect.value === 'Tunai';
                amountInput.readOnly = !isCash;
                if (!isCash) {
                    amountInput.value = String(total);
                }
                changeDisplay.textContent = formatRp(Number(amountInput.value || 0) - total);
            };

            methodSelect?.addEventListener('change', syncPayment);
            amountInput?.addEventListener('input', syncPayment);
            syncPayment();
        </script>
    @endpush
@endsection
