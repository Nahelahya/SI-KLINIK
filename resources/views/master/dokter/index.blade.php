@extends('layouts.app')

@section('title', 'Data Master — Dokter')

@section('content')
    @include('master.partials.tabs')

    <div class="rounded-xl border border-slate-200 bg-white shadow-sm">
        <div class="flex flex-wrap items-center justify-between gap-3 border-b border-slate-100 p-4">
            <form method="GET" action="{{ route('master.dokter.index') }}" class="flex flex-wrap gap-2">
                <input type="text" name="q" value="{{ $search }}" placeholder="Cari nama / spesialisasi / STR..." class="w-72 rounded-lg border border-slate-300 px-3 py-2 text-sm outline-none focus:border-teal-500 focus:ring-2 focus:ring-teal-500/20">
                <button type="submit" class="rounded-lg bg-slate-800 px-4 py-2 text-sm font-medium text-white hover:bg-slate-700">Cari</button>
                @if ($search !== '')
                    <a href="{{ route('master.dokter.index') }}" class="self-center text-sm text-slate-500 hover:underline">Reset</a>
                @endif
            </form>
            <a href="{{ route('master.dokter.create') }}" class="rounded-lg bg-teal-600 px-4 py-2 text-sm font-semibold text-white hover:bg-teal-700">+ Tambah Dokter</a>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-slate-50 text-xs uppercase text-slate-500">
                    <tr>
                        <th class="px-4 py-3">ID</th>
                        <th class="px-4 py-3">Nama Dokter</th>
                        <th class="px-4 py-3">Spesialisasi</th>
                        <th class="px-4 py-3">No. STR</th>
                        <th class="px-4 py-3">Username Login</th>
                        <th class="px-4 py-3">Status</th>
                        <th class="px-4 py-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($doctors as $doctor)
                        <tr class="hover:bg-slate-50/60">
                            <td class="px-4 py-3 text-slate-500">{{ str_pad((string) $doctor->doctor_id, 2, '0', STR_PAD_LEFT) }}</td>
                            <td class="px-4 py-3 font-medium text-slate-900">{{ $doctor->doctor_name }}</td>
                            <td class="px-4 py-3 text-slate-600">{{ $doctor->specialization }}</td>
                            <td class="px-4 py-3 text-slate-600">{{ $doctor->license_number }}</td>
                            <td class="px-4 py-3 text-slate-600">{{ $doctor->user?->username ?: '—' }}</td>
                            <td class="px-4 py-3"><x-status-badge :status="$doctor->user?->status ?? 'nonaktif'" /></td>
                            <td class="px-4 py-3 text-right">
                                <div class="inline-flex items-center gap-2">
                                    <a href="{{ route('master.dokter.edit', $doctor) }}" class="rounded-md px-2.5 py-1 text-xs font-semibold text-teal-700 hover:bg-teal-50">Ubah</a>
                                    <form method="POST" action="{{ route('master.dokter.destroy', $doctor) }}" onsubmit="return confirm('Hapus dokter {{ addslashes($doctor->doctor_name) }} beserta akunnya?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="rounded-md px-2.5 py-1 text-xs font-semibold text-rose-600 hover:bg-rose-50">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="px-4 py-8 text-center text-sm text-slate-500">Tidak ada data dokter.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="flex flex-wrap items-center justify-between gap-2 border-t border-slate-100 px-4 py-3 text-xs text-slate-500">
            <span>Menampilkan {{ $doctors->firstItem() ?? 0 }}-{{ $doctors->lastItem() ?? 0 }} dari {{ $doctors->total() }} data dokter</span>
            {{ $doctors->links() }}
        </div>
    </div>
@endsection
