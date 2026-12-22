@extends('layouts.app')

@section('title', $service->exists ? 'Ubah Layanan' : 'Tambah Layanan')

@section('content')
    @include('master.partials.tabs')

    <div class="max-w-2xl rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
        <h2 class="mb-5 text-lg font-semibold text-slate-900">{{ $service->exists ? 'Ubah Data Layanan' : 'Tambah Layanan Baru' }}</h2>
        <form method="POST" action="{{ $service->exists ? route('master.layanan.update', $service) : route('master.layanan.store') }}" class="space-y-5">
            @csrf
            @if ($service->exists)
                @method('PUT')
            @endif

            <x-field label="Nama Layanan" name="service_name" :required="true">
                <input type="text" name="service_name" value="{{ old('service_name', $service->service_name) }}" required placeholder="Contoh: Pemeriksaan Umum"
                    class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm outline-none focus:border-teal-500 focus:ring-2 focus:ring-teal-500/20">
            </x-field>

            <x-field label="Deskripsi" name="description">
                <textarea name="description" rows="3" placeholder="Keterangan layanan"
                    class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm outline-none focus:border-teal-500 focus:ring-2 focus:ring-teal-500/20">{{ old('description', $service->description) }}</textarea>
            </x-field>

            <x-field label="Harga (Rp)" name="price" :required="true">
                <input type="number" name="price" value="{{ old('price', $service->price) }}" required min="0" step="1000"
                    class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm outline-none focus:border-teal-500 focus:ring-2 focus:ring-teal-500/20">
            </x-field>

            <div class="flex items-center gap-3 pt-2">
                <button type="submit" class="rounded-lg bg-teal-600 px-5 py-2.5 text-sm font-semibold text-white hover:bg-teal-700">Simpan</button>
                <a href="{{ route('master.layanan.index') }}" class="rounded-lg border border-slate-200 px-5 py-2.5 text-sm font-medium text-slate-700 hover:bg-slate-50">Batal</a>
            </div>
        </form>
    </div>
@endsection
