@extends('layouts.app')

@section('title', 'Data Master — Akun Pengguna')

@section('content')
    @include('master.partials.tabs')

    <div class="rounded-xl border border-slate-200 bg-white shadow-sm">
        <div class="flex flex-wrap items-center justify-between gap-3 border-b border-slate-100 p-4">
            <form method="GET" action="{{ route('master.akun.index') }}" class="flex flex-wrap items-center gap-2">
                <input type="text" name="q" value="{{ $search }}" placeholder="Cari nama / username..." class="w-60 rounded-lg border border-slate-300 px-3 py-2 text-sm outline-none focus:border-teal-500 focus:ring-2 focus:ring-teal-500/20">
                <select name="role_id" class="rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm outline-none focus:border-teal-500">
                    <option value="0">Semua Role</option>
                    @foreach ($roles as $roleOption)
                        <option value="{{ $roleOption->role_id }}" @selected($roleFilter === $roleOption->role_id)>{{ $roleOption->role_name }}</option>
                    @endforeach
                </select>
                <button type="submit" class="rounded-lg bg-slate-800 px-4 py-2 text-sm font-medium text-white hover:bg-slate-700">Cari</button>
            </form>
            <a href="{{ route('master.akun.create') }}" class="rounded-lg bg-teal-600 px-4 py-2 text-sm font-semibold text-white hover:bg-teal-700">+ Tambah Akun</a>
        </div>

        <p class="border-b border-slate-100 bg-slate-50 px-4 py-2 text-xs text-slate-500">Akun dokter dibuat dan dikelola bersama profil pada menu <strong>Dokter</strong>.</p>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-slate-50 text-xs uppercase text-slate-500">
                    <tr>
                        <th class="px-4 py-3">ID</th>
                        <th class="px-4 py-3">Nama</th>
                        <th class="px-4 py-3">Username</th>
                        <th class="px-4 py-3">Role</th>
                        <th class="px-4 py-3">Status</th>
                        <th class="px-4 py-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($users as $account)
                        <tr class="hover:bg-slate-50/60">
                            <td class="px-4 py-3 text-slate-500">{{ str_pad((string) $account->user_id, 2, '0', STR_PAD_LEFT) }}</td>
                            <td class="px-4 py-3 font-medium text-slate-900">{{ $account->name }}</td>
                            <td class="px-4 py-3 text-slate-600">{{ $account->username }}</td>
                            <td class="px-4 py-3 text-slate-600">{{ $account->role?->role_name }}</td>
                            <td class="px-4 py-3"><x-status-badge :status="$account->status" /></td>
                            <td class="px-4 py-3 text-right">
                                <div class="inline-flex items-center gap-2">
                                    <a href="{{ route('master.akun.edit', $account) }}" class="rounded-md px-2.5 py-1 text-xs font-semibold text-teal-700 hover:bg-teal-50">Ubah</a>
                                    <form method="POST" action="{{ route('master.akun.destroy', $account) }}" onsubmit="return confirm('Hapus akun {{ addslashes($account->name) }}?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="rounded-md px-2.5 py-1 text-xs font-semibold text-rose-600 hover:bg-rose-50">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="px-4 py-8 text-center text-sm text-slate-500">Tidak ada data akun.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="flex flex-wrap items-center justify-between gap-2 border-t border-slate-100 px-4 py-3 text-xs text-slate-500">
            <span>Menampilkan {{ $users->firstItem() ?? 0 }}-{{ $users->lastItem() ?? 0 }} dari {{ $users->total() }} data akun</span>
            {{ $users->links() }}
        </div>
    </div>
@endsection
