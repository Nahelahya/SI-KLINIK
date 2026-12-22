@extends('layouts.app')

@section('title', 'Ubah Kunjungan')

@section('content')
    <div class="mx-auto max-w-2xl space-y-5">
        <a href="{{ route('kunjungan.show', $visit) }}" class="inline-flex text-sm font-medium text-teal-700 hover:underline">← Kembali ke Detail</a>

        <div class="rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
            <h2 class="mb-1 text-lg font-semibold text-slate-900">Ubah Data Kunjungan</h2>
            <p class="mb-5 text-sm text-slate-500">{{ $visit->visit_number }} · {{ $visit->patient?->name }}</p>

            <form method="POST" action="{{ route('kunjungan.update', $visit) }}" class="space-y-5">
                @csrf
                @method('PUT')

                <x-field label="Tanggal Kunjungan" name="visit_date" :required="true">
                    <input type="date" name="visit_date" value="{{ old('visit_date', $visit->visit_date->toDateString()) }}" max="{{ now()->toDateString() }}" required
                        class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm outline-none focus:border-teal-500 focus:ring-2 focus:ring-teal-500/20">
                </x-field>

                <x-field label="Dokter" name="doctor_id" :required="true">
                    <select name="doctor_id" required class="w-full rounded-lg border border-slate-300 bg-white px-3.5 py-2.5 text-sm outline-none focus:border-teal-500">
                        @foreach ($doctors as $doctor)
                            <option value="{{ $doctor->doctor_id }}" @selected(old('doctor_id', $visit->doctor_id) == $doctor->doctor_id)>{{ $doctor->doctor_name }} — {{ $doctor->specialization }}</option>
                        @endforeach
                    </select>
                </x-field>

                <x-field label="Layanan" name="service_id" :required="true">
                    <select name="service_id" required class="w-full rounded-lg border border-slate-300 bg-white px-3.5 py-2.5 text-sm outline-none focus:border-teal-500">
                        @foreach ($services as $service)
                            <option value="{{ $service->service_id }}" @selected(old('service_id', $visit->service_id) == $service->service_id)>{{ $service->service_name }} — <x-rp :amount="$service->price" /></option>
                        @endforeach
                    </select>
                </x-field>

                <div class="flex items-center gap-3 pt-2">
                    <button type="submit" class="rounded-lg bg-teal-600 px-5 py-2.5 text-sm font-semibold text-white hover:bg-teal-700">Simpan Perubahan</button>
                    <a href="{{ route('kunjungan.show', $visit) }}" class="rounded-lg border border-slate-200 px-5 py-2.5 text-sm font-medium text-slate-700 hover:bg-slate-50">Batal</a>
                </div>
            </form>
        </div>
    </div>
@endsection
