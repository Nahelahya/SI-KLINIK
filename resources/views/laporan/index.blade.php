@extends('layouts.app')

@section('title', 'Laporan Klinik')

@section('content')
    <div class="mb-6">
        <h2 class="text-xl font-bold text-slate-900">Laporan Klinik</h2>
        <p class="mt-1 text-sm text-slate-500">Filter laporan kunjungan dan transaksi berdasarkan hari, bulan, tahun, atau rentang tanggal.</p>
    </div>

    <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
        <form method="GET" action="{{ route('laporan.index') }}" id="report-filter" class="grid gap-4 sm:grid-cols-2 lg:grid-cols-6">
            <x-field label="Jenis Laporan" name="jenis">
                <select name="jenis" class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm outline-none focus:border-teal-500">
                    <option value="transaksi" @selected($filters['jenis'] === 'transaksi')>Laporan Transaksi</option>
                    <option value="kunjungan" @selected($filters['jenis'] === 'kunjungan')>Laporan Kunjungan</option>
                </select>
            </x-field>

            <x-field label="Periode" name="mode">
                <select name="mode" id="report-mode" class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm outline-none focus:border-teal-500">
                    <option value="harian" @selected($filters['mode'] === 'harian')>Harian</option>
                    <option value="bulanan" @selected($filters['mode'] === 'bulanan')>Bulanan</option>
                    <option value="tahunan" @selected($filters['mode'] === 'tahunan')>Tahunan</option>
                    <option value="rentang" @selected($filters['mode'] === 'rentang')>Rentang Tanggal</option>
                </select>
            </x-field>

            <div class="report-field" data-modes="harian">
                <x-field label="Tanggal" name="tanggal">
                    <input type="date" name="tanggal" value="{{ $filters['tanggal'] }}" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm outline-none focus:border-teal-500">
                </x-field>
            </div>

            <div class="report-field" data-modes="bulanan">
                <x-field label="Bulan" name="bulan">
                    <select name="bulan" class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm outline-none focus:border-teal-500">
                        @foreach (['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'] as $month => $monthName)
                            <option value="{{ $month + 1 }}" @selected($filters['bulan'] === $month + 1)>{{ $monthName }}</option>
                        @endforeach
                    </select>
                </x-field>
            </div>

            <div class="report-field" data-modes="bulanan tahunan">
                <x-field label="Tahun" name="tahun">
                    <select name="tahun" class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm outline-none focus:border-teal-500">
                        @for ($year = now()->year; $year >= now()->year - 5; $year--)
                            <option value="{{ $year }}" @selected($filters['tahun'] === $year)>{{ $year }}</option>
                        @endfor
                    </select>
                </x-field>
            </div>

            <div class="report-field" data-modes="rentang">
                <x-field label="Dari Tanggal" name="dari">
                    <input type="date" name="dari" value="{{ $filters['dari'] }}" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm outline-none focus:border-teal-500">
                </x-field>
            </div>

            <div class="report-field" data-modes="rentang">
                <x-field label="Sampai Tanggal" name="sampai">
                    <input type="date" name="sampai" value="{{ $filters['sampai'] }}" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm outline-none focus:border-teal-500">
                </x-field>
            </div>

            <div class="flex items-end gap-2 sm:col-span-2 lg:col-span-6">
                <button type="submit" class="rounded-lg bg-slate-800 px-5 py-2 text-sm font-semibold text-white hover:bg-slate-700">Tampilkan Laporan</button>
                <a href="{{ route('laporan.pdf', request()->query()) }}" class="inline-flex items-center gap-2 rounded-lg bg-teal-600 px-5 py-2 text-sm font-semibold text-white hover:bg-teal-700">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 3v12m0 0l-4-4m4 4l4-4M4 17v3h16v-3"/></svg>
                    Unduh PDF
                </a>
            </div>
        </form>
    </div>

    <div class="mt-6 grid gap-4 sm:grid-cols-3">
        <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
            <div class="text-xs font-semibold uppercase tracking-wide text-slate-500">Total Kunjungan</div>
            <div class="mt-2 text-3xl font-bold text-slate-900">{{ $summary['total_kunjungan'] }}</div>
            <div class="mt-1 text-xs text-slate-500">{{ $filters['label'] }}</div>
        </div>
        <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
            <div class="text-xs font-semibold uppercase tracking-wide text-slate-500">Transaksi Lunas</div>
            <div class="mt-2 text-3xl font-bold text-slate-900">{{ $summary['transaksi_lunas'] }}</div>
            <div class="mt-1 text-xs text-slate-500">Pembayaran selesai pada periode ini</div>
        </div>
        <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
            <div class="text-xs font-semibold uppercase tracking-wide text-slate-500">Total Pendapatan</div>
            <div class="mt-2 text-2xl font-bold text-teal-700"><x-rp :amount="$summary['total_pendapatan']" /></div>
            <div class="mt-1 text-xs text-slate-500">Akumulasi transaksi lunas</div>
        </div>
    </div>

    <div class="mt-6 rounded-xl border border-slate-200 bg-white shadow-sm">
        <div class="flex flex-wrap items-center justify-between gap-2 border-b border-slate-100 p-4">
            <div>
                <h3 class="text-base font-semibold text-slate-900">{{ $filters['jenis'] === 'kunjungan' ? 'Laporan Kunjungan' : 'Laporan Transaksi' }}</h3>
                <p class="mt-0.5 text-xs text-slate-500">Periode: {{ $filters['label'] }}</p>
            </div>
            <span class="text-xs text-slate-500">{{ $rows->total() }} data</span>
        </div>

        <div class="overflow-x-auto">
            @if ($filters['jenis'] === 'kunjungan')
                <table class="w-full text-left text-sm">
                    <thead class="bg-slate-50 text-xs uppercase text-slate-500">
                        <tr>
                            <th class="px-4 py-3">No. Kunjungan</th>
                            <th class="px-4 py-3">Tanggal</th>
                            <th class="px-4 py-3">Pasien</th>
                            <th class="px-4 py-3">Dokter</th>
                            <th class="px-4 py-3">Layanan</th>
                            <th class="px-4 py-3">Status</th>
                            <th class="px-4 py-3 text-right">Tagihan</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse ($rows as $row)
                            <tr class="hover:bg-slate-50/60">
                                <td class="px-4 py-3 font-mono text-xs font-semibold text-slate-900">{{ $row->visit_number }}</td>
                                <td class="px-4 py-3 text-slate-600">{{ $row->visit_date->format('d/m/Y') }}</td>
                                <td class="px-4 py-3 text-slate-800">{{ $row->patient?->name }}</td>
                                <td class="px-4 py-3 text-slate-600">{{ $row->doctor?->doctor_name }}</td>
                                <td class="px-4 py-3 text-slate-600">{{ $row->service?->service_name }}</td>
                                <td class="px-4 py-3"><x-status-badge :status="$row->visit_status" /></td>
                                <td class="px-4 py-3 text-right font-medium text-slate-900"><x-rp :amount="$row->totalBill()" /></td>
                            </tr>
                        @empty
                            <tr><td colspan="7" class="px-4 py-8 text-center text-sm text-slate-500">Tidak ada data kunjungan pada periode ini.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            @else
                <table class="w-full text-left text-sm">
                    <thead class="bg-slate-50 text-xs uppercase text-slate-500">
                        <tr>
                            <th class="px-4 py-3">No. Transaksi</th>
                            <th class="px-4 py-3">Tanggal</th>
                            <th class="px-4 py-3">Pasien</th>
                            <th class="px-4 py-3">Dokter</th>
                            <th class="px-4 py-3">Metode</th>
                            <th class="px-4 py-3">Kasir</th>
                            <th class="px-4 py-3 text-right">Total</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse ($rows as $row)
                            <tr class="hover:bg-slate-50/60">
                                <td class="px-4 py-3 font-mono text-xs font-semibold text-slate-900">{{ $row->transaction_number }}</td>
                                <td class="px-4 py-3 text-slate-600">{{ $row->transaction_date->format('d/m/Y') }}</td>
                                <td class="px-4 py-3 text-slate-800">{{ $row->visit?->patient?->name }}</td>
                                <td class="px-4 py-3 text-slate-600">{{ $row->visit?->doctor?->doctor_name }}</td>
                                <td class="px-4 py-3 text-slate-600">{{ $row->payment_method }}</td>
                                <td class="px-4 py-3 text-slate-600">{{ $row->cashier?->name }}</td>
                                <td class="px-4 py-3 text-right font-medium text-slate-900"><x-rp :amount="$row->total" /></td>
                            </tr>
                        @empty
                            <tr><td colspan="7" class="px-4 py-8 text-center text-sm text-slate-500">Tidak ada data transaksi pada periode ini.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            @endif
        </div>

        @if ($rows->hasPages())
            <div class="border-t border-slate-100 px-4 py-3">{{ $rows->links() }}</div>
        @endif
    </div>

    @push('scripts')
        <script>
            const modeSelect = document.getElementById('report-mode');
            const fields = document.querySelectorAll('.report-field');

            const syncFields = () => {
                fields.forEach((field) => {
                    const modes = (field.dataset.modes ?? '').split(' ');
                    field.classList.toggle('hidden', !modes.includes(modeSelect.value));
                });
            };

            modeSelect?.addEventListener('change', syncFields);
            syncFields();
        </script>
    @endpush
@endsection
