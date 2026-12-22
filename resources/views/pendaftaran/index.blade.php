@extends('layouts.app')

@section('title', 'Pendaftaran Pasien')

@section('content')
    <div class="mb-6 flex flex-wrap items-end justify-between gap-4">
        <div>
            <h2 class="text-xl font-bold text-slate-900">Cari Pasien untuk Pendaftaran</h2>
            <p class="mt-1 text-sm text-slate-500">Pilih pasien terdaftar untuk membuat kunjungan baru, atau daftarkan pasien baru.</p>
        </div>
        <a href="#pasien-baru" class="rounded-lg bg-teal-600 px-4 py-2 text-sm font-semibold text-white hover:bg-teal-700">+ Pasien Baru</a>
    </div>

    <div class="grid gap-6 lg:grid-cols-3">
        <div class="rounded-xl border border-slate-200 bg-white shadow-sm lg:col-span-2">
            <div class="border-b border-slate-100 p-4">
                <form method="GET" action="{{ route('pendaftaran.index') }}" class="flex flex-wrap gap-2">
                    <input type="text" name="q" value="{{ $search }}" placeholder="Cari nama / NIK / telepon pasien..." class="w-full flex-1 rounded-lg border border-slate-300 px-3 py-2 text-sm outline-none focus:border-teal-500 focus:ring-2 focus:ring-teal-500/20">
                    <button type="submit" class="rounded-lg bg-slate-800 px-4 py-2 text-sm font-medium text-white hover:bg-slate-700">Cari</button>
                    @if ($search !== '')
                        <a href="{{ route('pendaftaran.index') }}" class="self-center text-sm text-slate-500 hover:underline">Reset</a>
                    @endif
                </form>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="bg-slate-50 text-xs uppercase text-slate-500">
                        <tr>
                            <th class="px-4 py-3">NIK</th>
                            <th class="px-4 py-3">Nama Pasien</th>
                            <th class="px-4 py-3">Jenis Kelamin</th>
                            <th class="px-4 py-3">Telepon</th>
                            <th class="px-4 py-3 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse ($patients as $patient)
                            <tr class="hover:bg-slate-50/60">
                                <td class="px-4 py-3 font-mono text-xs text-slate-600">{{ $patient->nik }}</td>
                                <td class="px-4 py-3 font-medium text-slate-900">{{ $patient->name }}</td>
                                <td class="px-4 py-3 text-slate-600">{{ $patient->gender === 'L' ? 'Laki-laki' : 'Perempuan' }}</td>
                                <td class="px-4 py-3 text-slate-600">{{ $patient->phone ?: '—' }}</td>
                                <td class="px-4 py-3 text-right">
                                    <a href="{{ route('pendaftaran.kunjungan', $patient) }}" class="rounded-lg bg-teal-600 px-3 py-1.5 text-xs font-semibold text-white hover:bg-teal-700">Daftarkan Kunjungan</a>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="5" class="px-4 py-8 text-center text-sm text-slate-500">Pasien tidak ditemukan. Silakan daftarkan pasien baru.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            @if ($patients->isNotEmpty())
                <p class="border-t border-slate-100 px-4 py-2 text-xs text-slate-500">Menampilkan maksimal 20 pasien. Gunakan pencarian untuk hasil lebih spesifik.</p>
            @endif
        </div>

        <div id="pasien-baru" class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
            <h3 class="mb-4 text-base font-semibold text-slate-900">Daftarkan Pasien Baru</h3>
            <form method="POST" action="{{ route('pendaftaran.pasien.store') }}" class="space-y-4">
                @csrf

                <x-field label="NIK" name="nik" :required="true" hint="16 digit sesuai KTP">
                    <input type="text" name="nik" value="{{ old('nik') }}" required maxlength="16" pattern="[0-9]{16}" placeholder="3271..."
                        class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm outline-none focus:border-teal-500 focus:ring-2 focus:ring-teal-500/20">
                </x-field>

                <x-field label="Nama Pasien" name="name" :required="true">
                    <input type="text" name="name" value="{{ old('name') }}" required placeholder="Nama lengkap"
                        class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm outline-none focus:border-teal-500 focus:ring-2 focus:ring-teal-500/20">
                </x-field>

                <div class="grid grid-cols-2 gap-3">
                    <x-field label="Tanggal Lahir" name="birth_date">
                        <input type="date" name="birth_date" value="{{ old('birth_date') }}"
                            class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm outline-none focus:border-teal-500 focus:ring-2 focus:ring-teal-500/20">
                    </x-field>

                    <x-field label="Jenis Kelamin" name="gender" :required="true">
                        <select name="gender" required class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm outline-none focus:border-teal-500">
                            <option value="">Pilih</option>
                            <option value="L" @selected(old('gender') === 'L')>Laki-laki</option>
                            <option value="P" @selected(old('gender') === 'P')>Perempuan</option>
                        </select>
                    </x-field>
                </div>

                <x-field label="Telepon" name="phone">
                    <input type="text" name="phone" value="{{ old('phone') }}"
                        class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm outline-none focus:border-teal-500 focus:ring-2 focus:ring-teal-500/20">
                </x-field>

                <x-field label="Alamat" name="address">
                    <textarea name="address" rows="2" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm outline-none focus:border-teal-500 focus:ring-2 focus:ring-teal-500/20">{{ old('address') }}</textarea>
                </x-field>

                <button type="submit" class="w-full rounded-lg bg-teal-600 px-4 py-2.5 text-sm font-semibold text-white hover:bg-teal-700">Simpan &amp; Lanjut Kunjungan</button>
            </form>
        </div>
    </div>
@endsection
