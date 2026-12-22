@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
    @php
        $user = auth()->user();
        $isAdmin = $user->hasRole(\App\Models\Role::ADMIN);
        $isPetugas = $user->hasRole(\App\Models\Role::PETUGAS);
        $isDokter = $user->hasRole(\App\Models\Role::DOKTER);
        $isPimpinan = $user->hasRole(\App\Models\Role::PIMPINAN);
    @endphp

    <div class="mb-6 flex flex-wrap items-end justify-between gap-4">
        <div>
            <h2 class="text-2xl font-bold text-slate-900">Selamat datang, {{ $user->name }}</h2>
            <p class="mt-1 text-sm text-slate-500">Ringkasan aktivitas klinik hari ini, {{ now()->translatedFormat('d F Y') }}.</p>
        </div>
        <div class="flex flex-wrap gap-2">
            @if ($isAdmin)
                <a href="{{ route('master.obat.index') }}" class="rounded-lg bg-teal-600 px-4 py-2 text-sm font-semibold text-white hover:bg-teal-700">Kelola Data Master</a>
            @endif
            @if ($isPetugas || $isAdmin)
                <a href="{{ route('pendaftaran.index') }}" class="rounded-lg bg-white px-4 py-2 text-sm font-semibold text-slate-700 ring-1 ring-slate-200 hover:bg-slate-50">Pendaftaran Pasien</a>
                <a href="{{ route('transaksi.index') }}" class="rounded-lg bg-white px-4 py-2 text-sm font-semibold text-slate-700 ring-1 ring-slate-200 hover:bg-slate-50">Pembayaran</a>
            @endif
            @if ($isDokter || $isAdmin)
                <a href="{{ route('pemeriksaan.index') }}" class="rounded-lg bg-white px-4 py-2 text-sm font-semibold text-slate-700 ring-1 ring-slate-200 hover:bg-slate-50">Pemeriksaan</a>
            @endif
            @if ($isPimpinan || $isAdmin)
                <a href="{{ route('laporan.index') }}" class="rounded-lg bg-white px-4 py-2 text-sm font-semibold text-slate-700 ring-1 ring-slate-200 hover:bg-slate-50">Lihat Laporan</a>
            @endif
        </div>
    </div>

    <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
        <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
            <div class="text-xs font-semibold uppercase tracking-wide text-slate-500">Total Pasien</div>
            <div class="mt-2 text-3xl font-bold text-slate-900">{{ $totalPatients }}</div>
            <div class="mt-1 text-xs text-slate-500">Data pasien terdaftar</div>
        </div>
        <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
            <div class="text-xs font-semibold uppercase tracking-wide text-slate-500">Kunjungan Hari Ini</div>
            <div class="mt-2 text-3xl font-bold text-slate-900">{{ $visitsToday }}</div>
            <div class="mt-1 text-xs text-slate-500">{{ $waitingExamination }} menunggu pemeriksaan</div>
        </div>
        <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
            <div class="text-xs font-semibold uppercase tracking-wide text-slate-500">Menunggu Pembayaran</div>
            <div class="mt-2 text-3xl font-bold text-amber-600">{{ $waitingPayment }}</div>
            <div class="mt-1 text-xs text-slate-500">Kunjungan siap dibayar</div>
        </div>
        <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
            <div class="text-xs font-semibold uppercase tracking-wide text-slate-500">Pendapatan Hari Ini</div>
            <div class="mt-2 text-2xl font-bold text-teal-700"><x-rp :amount="$todayIncome" /></div>
            <div class="mt-1 text-xs text-slate-500">Bulan ini: <x-rp :amount="$monthIncome" /></div>
        </div>
    </div>

    @if ($myExaminations->isNotEmpty())
        <div class="mt-6 rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
            <div class="mb-4 flex items-center justify-between">
                <h3 class="text-base font-semibold text-slate-900">Antrean Pemeriksaan Saya</h3>
                <a href="{{ route('pemeriksaan.index') }}" class="text-sm font-medium text-teal-700 hover:underline">Lihat semua</a>
            </div>
            <div class="divide-y divide-slate-100">
                @foreach ($myExaminations as $queuedVisit)
                    <div class="flex flex-wrap items-center justify-between gap-3 py-3">
                        <div>
                            <div class="text-sm font-semibold text-slate-900">{{ $queuedVisit->patient?->name }}</div>
                            <div class="text-xs text-slate-500">{{ $queuedVisit->visit_number }} · {{ $queuedVisit->service?->service_name }}</div>
                        </div>
                        <a href="{{ route('pemeriksaan.edit', $queuedVisit) }}" class="rounded-lg bg-teal-600 px-3 py-1.5 text-xs font-semibold text-white hover:bg-teal-700">Periksa</a>
                    </div>
                @endforeach
            </div>
        </div>
    @endif

    <div class="mt-6 grid gap-6 lg:grid-cols-3">
        <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm lg:col-span-2">
            <div class="mb-4 flex items-center justify-between">
                <h3 class="text-base font-semibold text-slate-900">Kunjungan Terbaru</h3>
                @if ($isPetugas || $isAdmin)
                    <a href="{{ route('kunjungan.index') }}" class="text-sm font-medium text-teal-700 hover:underline">Kelola kunjungan</a>
                @endif
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="border-b border-slate-200 text-xs uppercase text-slate-500">
                        <tr>
                            <th class="py-2.5 pr-4">No. Kunjungan</th>
                            <th class="py-2.5 pr-4">Pasien</th>
                            <th class="py-2.5 pr-4">Dokter</th>
                            <th class="py-2.5 pr-4">Tanggal</th>
                            <th class="py-2.5">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse ($recentVisits as $recentVisit)
                            <tr>
                                <td class="py-3 pr-4 font-medium text-slate-900">{{ $recentVisit->visit_number }}</td>
                                <td class="py-3 pr-4 text-slate-700">{{ $recentVisit->patient?->name }}</td>
                                <td class="py-3 pr-4 text-slate-700">{{ $recentVisit->doctor?->doctor_name }}</td>
                                <td class="py-3 pr-4 text-slate-600">{{ $recentVisit->visit_date->format('d/m/Y') }}</td>
                                <td class="py-3"><x-status-badge :status="$recentVisit->visit_status" /></td>
                            </tr>
                        @empty
                            <tr><td colspan="5" class="py-6 text-center text-sm text-slate-500">Belum ada data kunjungan.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
            <h3 class="mb-4 text-base font-semibold text-slate-900">Status Kunjungan</h3>
            @php($maxStatus = max(1, (int) $visitsByStatus->max()))
            <div class="space-y-4">
                @foreach ([
                    \App\Models\Visit::MENUNGGU_PEMERIKSAAN => 'bg-sky-500',
                    \App\Models\Visit::MENUNGGU_PEMBAYARAN => 'bg-amber-500',
                    \App\Models\Visit::LUNAS => 'bg-emerald-500',
                    \App\Models\Visit::DIBATALKAN => 'bg-rose-500',
                ] as $status => $barColor)
                    @php($count = (int) ($visitsByStatus[$status] ?? 0))
                    <div>
                        <div class="mb-1 flex justify-between text-sm">
                            <span class="text-slate-700">{{ $status }}</span>
                            <span class="font-semibold text-slate-900">{{ $count }}</span>
                        </div>
                        <div class="h-2 overflow-hidden rounded-full bg-slate-100">
                            <div class="h-2 rounded-full {{ $barColor }}" style="width: {{ (int) round($count / $maxStatus * 100) }}%"></div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
@endsection
