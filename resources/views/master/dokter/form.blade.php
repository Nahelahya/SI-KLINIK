@extends('layouts.app')

@section('title', $doctor->exists ? 'Ubah Dokter' : 'Tambah Dokter')

@section('content')
    @include('master.partials.tabs')

    <div class="max-w-3xl rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
        <h2 class="mb-5 text-lg font-semibold text-slate-900">{{ $doctor->exists ? 'Ubah Data Dokter' : 'Tambah Dokter Baru' }}</h2>
        <form method="POST" action="{{ $doctor->exists ? route('master.dokter.update', $doctor) : route('master.dokter.store') }}" class="space-y-5">
            @csrf
            @if ($doctor->exists)
                @method('PUT')
            @endif

            <div class="grid gap-5 sm:grid-cols-2">
                <x-field label="Nama Dokter" name="doctor_name" :required="true">
                    <input type="text" name="doctor_name" value="{{ old('doctor_name', $doctor->doctor_name) }}" required placeholder="dr. Andi Pratama"
                        class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm outline-none focus:border-teal-500 focus:ring-2 focus:ring-teal-500/20">
                </x-field>

                <x-field label="Spesialisasi" name="specialization" :required="true">
                    <input type="text" name="specialization" value="{{ old('specialization', $doctor->specialization) }}" required placeholder="Dokter Umum"
                        class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm outline-none focus:border-teal-500 focus:ring-2 focus:ring-teal-500/20">
                </x-field>

                <x-field label="Nomor STR" name="license_number" :required="true">
                    <input type="text" name="license_number" value="{{ old('license_number', $doctor->license_number) }}" required
                        class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm outline-none focus:border-teal-500 focus:ring-2 focus:ring-teal-500/20">
                </x-field>

                <x-field label="Telepon" name="phone">
                    <input type="text" name="phone" value="{{ old('phone', $doctor->phone) }}"
                        class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm outline-none focus:border-teal-500 focus:ring-2 focus:ring-teal-500/20">
                </x-field>
            </div>

            <div class="rounded-lg border border-slate-200 bg-slate-50 p-4">
                <h3 class="mb-3 text-sm font-semibold text-slate-900">Akun Login Dokter</h3>
                <div class="grid gap-5 sm:grid-cols-3">
                    <x-field label="Username" name="username" :required="true">
                        <input type="text" name="username" value="{{ old('username', $user->username) }}" required
                            class="w-full rounded-lg border border-slate-300 bg-white px-3.5 py-2.5 text-sm outline-none focus:border-teal-500 focus:ring-2 focus:ring-teal-500/20">
                    </x-field>

                    <x-field label="Password" name="password" :required="!$doctor->exists" :hint="$doctor->exists ? 'Kosongkan jika tidak diganti' : 'Minimal 6 karakter'">
                        <input type="password" name="password"
                            class="w-full rounded-lg border border-slate-300 bg-white px-3.5 py-2.5 text-sm outline-none focus:border-teal-500 focus:ring-2 focus:ring-teal-500/20">
                    </x-field>

                    <x-field label="Status Akun" name="status" :required="true">
                        <select name="status" required class="w-full rounded-lg border border-slate-300 bg-white px-3.5 py-2.5 text-sm outline-none focus:border-teal-500 focus:ring-2 focus:ring-teal-500/20">
                            <option value="aktif" @selected(old('status', $user->status ?: 'aktif') === 'aktif')>Aktif</option>
                            <option value="nonaktif" @selected(old('status', $user->status) === 'nonaktif')>Nonaktif</option>
                        </select>
                    </x-field>
                </div>
            </div>

            <div class="flex items-center gap-3 pt-2">
                <button type="submit" class="rounded-lg bg-teal-600 px-5 py-2.5 text-sm font-semibold text-white hover:bg-teal-700">Simpan</button>
                <a href="{{ route('master.dokter.index') }}" class="rounded-lg border border-slate-200 px-5 py-2.5 text-sm font-medium text-slate-700 hover:bg-slate-50">Batal</a>
            </div>
        </form>
    </div>
@endsection
