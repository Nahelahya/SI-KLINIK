@extends('layouts.app')

@section('title', $medicine->exists ? 'Ubah Obat' : 'Tambah Obat')

@section('content')
    @include('master.partials.tabs')

    <div class="max-w-2xl rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
        <h2 class="mb-5 text-lg font-semibold text-slate-900">{{ $medicine->exists ? 'Ubah Data Obat' : 'Tambah Obat Baru' }}</h2>
        <form method="POST" action="{{ $medicine->exists ? route('master.obat.update', $medicine) : route('master.obat.store') }}" class="space-y-5">
            @csrf
            @if ($medicine->exists)
                @method('PUT')
            @endif

            <x-field label="Nama Obat" name="medicine_name" :required="true">
                <input type="text" name="medicine_name" value="{{ old('medicine_name', $medicine->medicine_name) }}" required placeholder="Contoh: Paracetamol 500mg"
                    class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm outline-none focus:border-teal-500 focus:ring-2 focus:ring-teal-500/20">
            </x-field>

            <div class="grid gap-5 sm:grid-cols-2">
                <x-field label="Satuan" name="unit" :required="true">
                    <input type="text" name="unit" value="{{ old('unit', $medicine->unit) }}" required placeholder="Strip / Botol / Kotak"
                        class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm outline-none focus:border-teal-500 focus:ring-2 focus:ring-teal-500/20">
                </x-field>

                <x-field label="Harga (Rp)" name="price" :required="true">
                    <input type="number" name="price" value="{{ old('price', $medicine->price) }}" required min="0" step="100"
                        class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm outline-none focus:border-teal-500 focus:ring-2 focus:ring-teal-500/20">
                </x-field>
            </div>

            <x-field label="Stok" name="stock" :required="true">
                <input type="number" name="stock" value="{{ old('stock', $medicine->stock) }}" required min="0"
                    class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm outline-none focus:border-teal-500 focus:ring-2 focus:ring-teal-500/20">
            </x-field>

            <div class="flex items-center gap-3 pt-2">
                <button type="submit" class="rounded-lg bg-teal-600 px-5 py-2.5 text-sm font-semibold text-white hover:bg-teal-700">Simpan</button>
                <a href="{{ route('master.obat.index') }}" class="rounded-lg border border-slate-200 px-5 py-2.5 text-sm font-medium text-slate-700 hover:bg-slate-50">Batal</a>
            </div>
        </form>
    </div>
@endsection
