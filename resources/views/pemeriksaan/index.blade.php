@extends('layouts.app')

@section('title', 'Pemeriksaan Pasien')

@section('content')
    <div class="mb-6">
        <h2 class="text-xl font-bold text-slate-900">Antrean Pemeriksaan</h2>
        <p class="mt-1 text-sm text-slate-500">Input keluhan, diagnosis, tindakan, dan resep obat untuk pasien.</p>
    </div>

    <div class="rounded-xl border border-slate-200 bg-white shadow-sm">
        <form method="GET" action="{{ route('pemeriksaan.index') }}" class="flex flex-wrap items-center gap-2 border-b border-slate-100 p-4">
            <input type="text" name="q" value="{{ $search }}" placeholder="Cari no. kunjungan / nama pasien..." class="w-full flex-1 rounded-lg border border-slate-300 px-3 py-2 text-sm outline-none focus:border-teal-500">
            <input type="date" name="tanggal" value="{{ $date }}" class="rounded-lg border border-slate-300 px-3 py-2 text-sm outline-none focus:border-teal-500">
            <select name="status" class="rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm outline-none focus:border-teal-500">
                <option value="">Semua Status</option>
                @foreach ([\App\Models\Visit::MENUNGGU_PEMERIKSAAN, \App\Models\Visit::MENUNGGU_PEMBAYARAN, \App\Models\Visit::LUNAS] as $option)
                    <option value="{{ $option }}" @selected($status === $option)>{{ $option }}</option>
                @endforeach
            </select>
            <button type="submit" class="rounded-lg bg-slate-800 px-4 py-2 text-sm font-medium text-white hover:bg-slate-700">Filter</button>
            @if ($search !== '' || $status !== '' || $date !== '')
                <a href="{{ route('pemeriksaan.index') }}" class="self-center text-sm text-slate-500 hover:underline">Reset</a>
            @endif
        </form>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-slate-50 text-xs uppercase text-slate-500">
                    <tr>
                        <th class="px-4 py-3">No. Kunjungan</th>
                        <th class="px-4 py-3">Tanggal</th>
                        <th class="px-4 py-3">Pasien</th>
                        <th class="px-4 py-3">Dokter</th>
                        <th class="px-4 py-3">Layanan</th>
                        <th class="px-4 py-3">Status</th>
                        <th class="px-4 py-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($visits as $visit)
                        <tr class="hover:bg-slate-50/60">
                            <td class="px-4 py-3 font-mono text-xs font-semibold text-slate-900">{{ $visit->visit_number }}</td>
                            <td class="px-4 py-3 text-slate-600">{{ $visit->visit_date->format('d/m/Y') }}</td>
                            <td class="px-4 py-3 font-medium text-slate-900">{{ $visit->patient?->name }}</td>
                            <td class="px-4 py-3 text-slate-600">{{ $visit->doctor?->doctor_name }}</td>
                            <td class="px-4 py-3 text-slate-600">{{ $visit->service?->service_name }}</td>
                            <td class="px-4 py-3"><x-status-badge :status="$visit->visit_status" /></td>
                            <td class="px-4 py-3 text-right">
                                @if ($visit->isEditable())
                                    <a href="{{ route('pemeriksaan.edit', $visit) }}" class="rounded-md px-2.5 py-1 text-xs font-semibold text-teal-700 hover:bg-teal-50">{{ $visit->examination ? 'Ubah Hasil' : 'Periksa' }}</a>
                                @else
                                    <a href="{{ route('kunjungan.show', $visit) }}" class="rounded-md px-2.5 py-1 text-xs font-semibold text-slate-500 hover:bg-slate-100">Lihat</a>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="px-4 py-8 text-center text-sm text-slate-500">Tidak ada kunjungan pada filter ini.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="flex flex-wrap items-center justify-between gap-2 border-t border-slate-100 px-4 py-3 text-xs text-slate-500">
            <span>Menampilkan {{ $visits->firstItem() ?? 0 }}-{{ $visits->lastItem() ?? 0 }} dari {{ $visits->total() }} kunjungan</span>
            {{ $visits->links() }}
        </div>
    </div>
@endsection
