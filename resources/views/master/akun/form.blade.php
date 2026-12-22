@extends('layouts.app')

@section('title', $user->exists ? 'Ubah Akun' : 'Tambah Akun')

@section('content')
    @include('master.partials.tabs')

    <div class="max-w-2xl rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
        <h2 class="mb-5 text-lg font-semibold text-slate-900">{{ $user->exists ? 'Ubah Data Akun' : 'Tambah Akun Pengguna' }}</h2>
        <form method="POST" action="{{ $user->exists ? route('master.akun.update', $user) : route('master.akun.store') }}" class="space-y-5">
            @csrf
            @if ($user->exists)
                @method('PUT')
            @endif

            <div class="grid gap-5 sm:grid-cols-2">
                <x-field label="Nama" name="name" :required="true">
                    <input type="text" name="name" value="{{ old('name', $user->name) }}" required
                        class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm outline-none focus:border-teal-500 focus:ring-2 focus:ring-teal-500/20">
                </x-field>

                <x-field label="Role" name="role_id" :required="true">
                    <select name="role_id" required class="w-full rounded-lg border border-slate-300 bg-white px-3.5 py-2.5 text-sm outline-none focus:border-teal-500 focus:ring-2 focus:ring-teal-500/20">
                        <option value="">Pilih role</option>
                        @foreach ($roles as $roleOption)
                            <option value="{{ $roleOption->role_id }}" @selected(old('role_id', $user->role_id) == $roleOption->role_id)>{{ $roleOption->role_name }}</option>
                        @endforeach
                    </select>
                </x-field>

                <x-field label="Username" name="username" :required="true">
                    <input type="text" name="username" value="{{ old('username', $user->username) }}" required
                        class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm outline-none focus:border-teal-500 focus:ring-2 focus:ring-teal-500/20">
                </x-field>

                <x-field label="Password" name="password" :required="!$user->exists" :hint="$user->exists ? 'Kosongkan jika tidak diganti' : 'Minimal 6 karakter'">
                    <input type="password" name="password"
                        class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm outline-none focus:border-teal-500 focus:ring-2 focus:ring-teal-500/20">
                </x-field>

                <x-field label="Status" name="status" :required="true">
                    <select name="status" required class="w-full rounded-lg border border-slate-300 bg-white px-3.5 py-2.5 text-sm outline-none focus:border-teal-500 focus:ring-2 focus:ring-teal-500/20">
                        <option value="aktif" @selected(old('status', $user->status ?: 'aktif') === 'aktif')>Aktif</option>
                        <option value="nonaktif" @selected(old('status', $user->status) === 'nonaktif')>Nonaktif</option>
                    </select>
                </x-field>
            </div>

            <div class="flex items-center gap-3 pt-2">
                <button type="submit" class="rounded-lg bg-teal-600 px-5 py-2.5 text-sm font-semibold text-white hover:bg-teal-700">Simpan</button>
                <a href="{{ route('master.akun.index') }}" class="rounded-lg border border-slate-200 px-5 py-2.5 text-sm font-medium text-slate-700 hover:bg-slate-50">Batal</a>
            </div>
        </form>
    </div>
@endsection
