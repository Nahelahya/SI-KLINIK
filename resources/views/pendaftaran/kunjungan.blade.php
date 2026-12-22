@extends('layouts.app')

@section('title', 'Pendaftaran Kunjungan')

@section('content')
    <div class="mx-auto max-w-3xl space-y-6">
        <a href="{{ route('pendaftaran.index') }}" class="inline-flex items-center gap-1 text-sm font-medium text-teal-700 hover:underline">← Kembali ke Pendaftaran</a>

        <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
            <div class="flex flex-wrap items-center justify-between gap-2">
                <div>
                    <h2 class="text-lg font-semibold text-slate-900">{{ $patient->name }}</h2>
                    <p class="mt-1 text-sm text-slate-500">NIK {{ $patient->nik }} · {{ $patient->gender === 'L' ? 'Laki-laki' : 'Perempuan' }} @if ($patient->phone) · {{ $patient->phone }} @endif</p>
                </div>
                <x-status-badge status="Pendaftaran Kunjungan" />
            </div>
        </div>

        <div class="rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
            <h3 class="mb-5 text-base font-semibold text-slate-900">Buat Nomor Kunjungan</h3>
            <form method="POST" action="{{ route('pendaftaran.kunjungan.store', $patient) }}" class="space-y-5">
                @csrf

                <x-field label="Tanggal Kunjungan" name="visit_date" :required="true">
                    <input type="date" name="visit_date" value="{{ old('visit_date', now()->toDateString()) }}" max="{{ now()->toDateString() }}" required
                        class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm outline-none focus:border-teal-500 focus:ring-2 focus:ring-teal-500/20">
                </x-field>

                <x-field label="Dokter" name="doctor_id" :required="true">
                    <select name="doctor_id" required class="w-full rounded-lg border border-slate-300 bg-white px-3.5 py-2.5 text-sm outline-none focus:border-teal-500 focus:ring-2 focus:ring-teal-500/20">
                        <option value="">Pilih dokter</option>
                        @foreach ($doctors as $doctor)
                            <option value="{{ $doctor->doctor_id }}" @selected(old('doctor_id') == $doctor->doctor_id)>{{ $doctor->doctor_name }} — {{ $doctor->specialization }}</option>
                        @endforeach
                    </select>
                </x-field>

                <x-field label="Layanan" name="service_id" :required="true">
                    <select name="service_id" required class="w-full rounded-lg border border-slate-300 bg-white px-3.5 py-2.5 text-sm outline-none focus:border-teal-500 focus:ring-2 focus:ring-teal-500/20">
                        <option value="">Pilih layanan</option>
                        @foreach ($services as $service)
                            <option value="{{ $service->service_id }}" @selected(old('service_id') == $service->service_id)>{{ $service->service_name }} — <x-rp :amount="$service->price" /></option>
                        @endforeach
                    </select>
                </x-field>

                <p class="rounded-lg bg-slate-50 px-4 py-3 text-xs text-slate-600">Nomor kunjungan akan dibuat otomatis dengan format <span class="font-mono font-semibold">KJ-YYYYMMDD-XXX</span> dan status awal <strong>Menunggu Pemeriksaan</strong>.</p>

                <div class="flex items-center gap-3 pt-2">
                    <button type="submit" class="rounded-lg bg-teal-600 px-5 py-2.5 text-sm font-semibold text-white hover:bg-teal-700">Simpan Kunjungan</button>
                    <a href="{{ route('pendaftaran.index') }}" class="rounded-lg border border-slate-200 px-5 py-2.5 text-sm font-medium text-slate-700 hover:bg-slate-50">Batal</a>
                </div>
            </form>
        </div>
    </div>
@endsection
