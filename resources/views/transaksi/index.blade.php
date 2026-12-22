@extends('layouts.app')

@section('title', 'Transaksi & Pembayaran')

@section('content')
    <div class="mb-6 flex flex-wrap items-end justify-between gap-4">
        <div>
            <h2 class="text-xl font-bold text-slate-900">Pembayaran &amp; Transaksi</h2>
            <p class="mt-1 text-sm text-slate-500">Periksa tagihan, proses pembayaran, dan cetak bukti transaksi.</p>
        </div>
    </div>

    <div class="mb-6 flex flex-wrap items-center justify-between gap-3">
        <div class="inline-flex rounded-lg border border-slate-200 bg-white p-1">
            <a href="{{ route('transaksi.index', ['tab' => 'menunggu']) }}" class="rounded-md px-4 py-2 text-sm font-semibold {{ $tab === 'menunggu' ? 'bg-teal-600 text-white' : 'text-slate-600 hover:bg-slate-50' }}">Menunggu Pembayaran</a>
            <a href="{{ route('transaksi.index', ['tab' => 'riwayat']) }}" class="rounded-md px-4 py-2 text-sm font-semibold {{ $tab === 'riwayat' ? 'bg-teal-600 text-white' : 'text-slate-600 hover:bg-slate-50' }}">Riwayat Transaksi</a>
        </div>
        <form method="GET" action="{{ route('transaksi.index') }}" class="flex flex-wrap gap-2">
            <input type="hidden" name="tab" value="{{ $tab }}">
            <input type="text" name="q" value="{{ $search }}" placeholder="Cari no. kunjungan / nama / no. transaksi..." class="w-72 rounded-lg border border-slate-300 px-3 py-2 text-sm outline-none focus:border-teal-500">
            <button type="submit" class="rounded-lg bg-slate-800 px-4 py-2 text-sm font-medium text-white hover:bg-slate-700">Cari</button>
            @if ($search !== '')
                <a href="{{ route('transaksi.index', ['tab' => $tab]) }}" class="self-center text-sm text-slate-500 hover:underline">Reset</a>
            @endif
        </form>
    </div>

    @if ($tab === 'riwayat')
        <div class="rounded-xl border border-slate-200 bg-white shadow-sm">
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="bg-slate-50 text-xs uppercase text-slate-500">
                        <tr>
                            <th class="px-4 py-3">No. Transaksi</th>
                            <th class="px-4 py-3">Tanggal</th>
                            <th class="px-4 py-3">Pasien</th>
                            <th class="px-4 py-3">Metode</th>
                            <th class="px-4 py-3">Total</th>
                            <th class="px-4 py-3">Bayar</th>
                            <th class="px-4 py-3">Kembalian</th>
                            <th class="px-4 py-3 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse ($transactions as $transaction)
                            <tr class="hover:bg-slate-50/60">
                                <td class="px-4 py-3 font-mono text-xs font-semibold text-slate-900">{{ $transaction->transaction_number }}</td>
                                <td class="px-4 py-3 text-slate-600">{{ $transaction->transaction_date->format('d/m/Y') }}</td>
                                <td class="px-4 py-3 text-slate-800">{{ $transaction->visit?->patient?->name }}</td>
                                <td class="px-4 py-3 text-slate-600">{{ $transaction->payment_method }}</td>
                                <td class="px-4 py-3 font-medium text-slate-900"><x-rp :amount="$transaction->total" /></td>
                                <td class="px-4 py-3 text-slate-600"><x-rp :amount="$transaction->amount_paid" /></td>
                                <td class="px-4 py-3 text-slate-600"><x-rp :amount="$transaction->change_amount" /></td>
                                <td class="px-4 py-3 text-right">
                                    <a href="{{ route('transaksi.struk', $transaction) }}" class="rounded-md px-2.5 py-1 text-xs font-semibold text-teal-700 hover:bg-teal-50">Cetak Bukti</a>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="8" class="px-4 py-8 text-center text-sm text-slate-500">Belum ada riwayat transaksi.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="flex flex-wrap items-center justify-between gap-2 border-t border-slate-100 px-4 py-3 text-xs text-slate-500">
                <span>Menampilkan {{ $transactions->firstItem() ?? 0 }}-{{ $transactions->lastItem() ?? 0 }} dari {{ $transactions->total() }} transaksi</span>
                {{ $transactions->links() }}
            </div>
        </div>
    @else
        <div class="grid gap-6 xl:grid-cols-3">
            <div class="rounded-xl border border-slate-200 bg-white shadow-sm xl:col-span-1">
                <div class="border-b border-slate-100 p-4">
                    <h3 class="text-sm font-semibold text-slate-900">Daftar Menunggu Pembayaran</h3>
                    <p class="mt-0.5 text-xs text-slate-500">{{ $visits->total() }} kunjungan siap dibayar</p>
                </div>
                <div class="divide-y divide-slate-100">
                    @forelse ($visits as $visit)
                        <a href="{{ route('transaksi.index', ['tab' => 'menunggu', 'visit' => $visit->visit_id]) }}" class="block px-4 py-3 transition {{ $selectedVisit?->visit_id === $visit->visit_id ? 'bg-teal-50 ring-1 ring-inset ring-teal-200' : 'hover:bg-slate-50' }}">
                            <div class="flex items-center justify-between gap-2">
                                <span class="font-mono text-xs font-semibold text-slate-900">{{ $visit->visit_number }}</span>
                                <span class="text-xs text-slate-500">{{ $visit->visit_date->format('d/m/Y') }}</span>
                            </div>
                            <div class="mt-1 text-sm font-medium text-slate-800">{{ $visit->patient?->name }}</div>
                            <div class="mt-0.5 flex items-center justify-between text-xs text-slate-500">
                                <span>{{ $visit->service?->service_name }}</span>
                                <span class="font-semibold text-teal-700"><x-rp :amount="$visit->totalBill()" /></span>
                            </div>
                        </a>
                    @empty
                        <p class="px-4 py-8 text-center text-sm text-slate-500">Tidak ada kunjungan yang menunggu pembayaran.</p>
                    @endforelse
                </div>
                @if ($visits->hasPages())
                    <div class="border-t border-slate-100 px-4 py-3">{{ $visits->links() }}</div>
                @endif
            </div>

            <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm xl:col-span-2">
                @if ($selectedVisit)
                    @php($items = $selectedVisit->billItems())
                    <div class="mb-5 flex flex-wrap items-start justify-between gap-3 border-b border-slate-100 pb-4">
                        <div>
                            <h3 class="text-base font-semibold text-slate-900">Tagihan {{ $selectedVisit->visit_number }}</h3>
                            <p class="mt-1 text-sm text-slate-600">{{ $selectedVisit->patient?->name }} · {{ $selectedVisit->doctor?->doctor_name }}</p>
                        </div>
                        <a href="{{ route('transaksi.bayar', $selectedVisit) }}" class="text-sm font-medium text-teal-700 hover:underline">Buka Form Pembayaran →</a>
                    </div>

                    <div class="overflow-x-auto">
                        <table class="w-full text-left text-sm">
                            <thead class="bg-slate-50 text-xs uppercase text-slate-500">
                                <tr><th class="px-3 py-2">Item</th><th class="px-3 py-2">Jumlah</th><th class="px-3 py-2">Harga</th><th class="px-3 py-2 text-right">Subtotal</th></tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100">
                                @foreach ($items as $item)
                                    <tr>
                                        <td class="px-3 py-2 font-medium text-slate-900">{{ $item['item_name'] }}</td>
                                        <td class="px-3 py-2 text-slate-600">{{ $item['quantity'] }} {{ $item['unit'] }}</td>
                                        <td class="px-3 py-2 text-slate-600"><x-rp :amount="$item['price']" /></td>
                                        <td class="px-3 py-2 text-right font-medium text-slate-900"><x-rp :amount="$item['subtotal']" /></td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <div class="mt-4 flex justify-end border-t border-slate-200 pt-4">
                        <div class="text-right">
                            <div class="text-xs uppercase text-slate-500">Total Tagihan</div>
                            <div class="text-2xl font-bold text-teal-700"><x-rp :amount="$selectedVisit->totalBill()" /></div>
                        </div>
                    </div>

                    <div class="mt-5 rounded-lg bg-slate-50 p-4 text-xs text-slate-600">
                        Pilih metode pembayaran dan masukkan jumlah bayar pada form pembayaran. Stok obat akan dikurangi otomatis setelah transaksi tersimpan.
                    </div>
                @else
                    <div class="flex h-64 items-center justify-center text-sm text-slate-500">Pilih kunjungan untuk melihat rincian tagihan.</div>
                @endif
            </div>
        </div>
    @endif
@endsection
