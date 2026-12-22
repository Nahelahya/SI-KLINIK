@extends('layouts.app')

@section('title', $patient->exists ? 'Ubah Pasien' : 'Tambah Pasien')

@section('content')
    @include('master.partials.tabs')

    <div class="max-w-3xl rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
        <h2 class="mb-5 text-lg font-semibold text-slate-900">{{ $patient->exists ? 'Ubah Data Pasien' : 'Tambah Pasien Baru' }}</h2>
        <form method="POST" action="{{ $patient->exists ? route('master.pasien.update', $patient) : route('master.pasien.store') }}" class="space-y-5">
            @csrf
            @if ($patient->exists)
                @method('PUT')
            @endif

            <div class="grid gap-5 sm:grid-cols-2">
                <x-field label="NIK" name="nik" :required="true" hint="16 digit sesuai KTP">
                    <input type="text" name="nik" value="{{ old('nik', $patient->nik) }}" required maxlength="16" pattern="[0-9]{16}"
                        class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm outline-none focus:border-teal-500 focus:ring-2 focus:ring-teal-500/20">
                </x-field>

                <x-field label="Nama Pasien" name="name" :required="true">
                    <input type="text" name="name" value="{{ old('name', $patient->name) }}" required
                        class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm outline-none focus:border-teal-500 focus:ring-2 focus:ring-teal-500/20">
                </x-field>

                <x-field label="Tanggal Lahir" name="birth_date">
                    <input type="date" name="birth_date" value="{{ old('birth_date', $patient->birth_date?->toDateString()) }}"
                        class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm outline-none focus:border-teal-500 focus:ring-2 focus:ring-teal-500/20">
                </x-field>

                <x-field label="Jenis Kelamin" name="gender" :required="true">
                    <select name="gender" required class="w-full rounded-lg border border-slate-300 bg-white px-3.5 py-2.5 text-sm outline-none focus:border-teal-500 focus:ring-2 focus:ring-teal-500/20">
                        <option value="">Pilih jenis kelamin</option>
                        <option value="L" @selected(old('gender', $patient->gender) === 'L')>Laki-laki</option>
                        <option value="P" @selected(old('gender', $patient->gender) === 'P')>Perempuan</option>
                    </select>
                </x-field>

                <x-field label="Telepon" name="phone">
                    <input type="text" name="phone" value="{{ old('phone', $patient->phone) }}"
                        class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm outline-none focus:border-teal-500 focus:ring-2 focus:ring-teal-500/20">
                </x-field>
            </div>

            <x-field label="Alamat" name="address">
                <textarea name="address" rows="3" class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm outline-none focus:border-teal-500 focus:ring-2 focus:ring-teal-500/20">{{ old('address', $patient->address) }}</textarea>
            </x-field>

            <div class="flex items-center gap-3 pt-2">
                <button type="submit" class="rounded-lg bg-teal-600 px-5 py-2.5 text-sm font-semibold text-white hover:bg-teal-700">Simpan</button>
                <a href="{{ route('master.pasien.index') }}" class="rounded-lg border border-slate-200 px-5 py-2.5 text-sm font-medium text-slate-700 hover:bg-slate-50">Batal</a>
            </div>
        </form>
    </div>
@endsection
