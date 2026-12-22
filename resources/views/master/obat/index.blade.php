@extends('layouts.app')

@section('title', 'Data Master — Obat')

@section('content')
    @include('master.partials.tabs')

    <div class="rounded-xl border border-slate-200 bg-white shadow-sm">
        <div class="flex flex-wrap items-center justify-between gap-3 border-b border-slate-100 p-4">
            <form method="GET" action="{{ route('master.obat.index') }}" class="flex flex-wrap gap-2">
                <input type="text" name="q" value="{{ $search }}" placeholder="Cari nama obat..." class="w-64 rounded-lg border border-slate-300 px-3 py-2 text-sm outline-none focus:border-teal-500 focus:ring-2 focus:ring-teal-500/20">
                <button type="submit" class="rounded-lg bg-slate-800 px-4 py-2 text-sm font-medium text-white hover:bg-slate-700">Cari</button>
                @if ($search !== '')
                    <a href="{{ route('master.obat.index') }}" class="self-center text-sm text-slate-500 hover:underline">Reset</a>
                @endif
            </form>
            <a href="{{ route('master.obat.create') }}" class="rounded-lg bg-teal-600 px-4 py-2 text-sm font-semibold text-white hover:bg-teal-700">+ Tambah Obat</a>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-slate-50 text-xs uppercase text-slate-500">
                    <tr>
                        <th class="px-4 py-3">ID</th>
                        <th class="px-4 py-3">Nama Obat</th>
                        <th class="px-4 py-3">Satuan</th>
                        <th class="px-4 py-3">Harga</th>
                        <th class="px-4 py-3">Stok</th>
                        <th class="px-4 py-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($medicines as $medicine)
                        <tr class="hover:bg-slate-50/60">
                            <td class="px-4 py-3 text-slate-500">{{ str_pad((string) $medicine->medicine_id, 2, '0', STR_PAD_LEFT) }}</td>
                            <td class="px-4 py-3 font-medium text-slate-900">{{ $medicine->medicine_name }}</td>
                            <td class="px-4 py-3 text-slate-600">{{ $medicine->unit }}</td>
                            <td class="px-4 py-3 text-slate-600"><x-rp :amount="$medicine->price" /></td>
                            <td class="px-4 py-3">
                                <span class="font-semibold {{ $medicine->stock <= 5 ? 'text-rose-600' : 'text-slate-800' }}">{{ $medicine->stock }}</span>
                            </td>
                            <td class="px-4 py-3 text-right">
                                <div class="inline-flex items-center gap-2">
                                    <a href="{{ route('master.obat.edit', $medicine) }}" class="rounded-md px-2.5 py-1 text-xs font-semibold text-teal-700 hover:bg-teal-50">Ubah</a>
                                    <form method="POST" action="{{ route('master.obat.destroy', $medicine) }}" onsubmit="return confirm('Hapus obat {{ addslashes($medicine->medicine_name) }}?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="rounded-md px-2.5 py-1 text-xs font-semibold text-rose-600 hover:bg-rose-50">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="px-4 py-8 text-center text-sm text-slate-500">Tidak ada data obat.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="flex flex-wrap items-center justify-between gap-2 border-t border-slate-100 px-4 py-3 text-xs text-slate-500">
            <span>Menampilkan {{ $medicines->firstItem() ?? 0 }}-{{ $medicines->lastItem() ?? 0 }} dari {{ $medicines->total() }} data obat</span>
            {{ $medicines->links() }}
        </div>
    </div>
@endsection
