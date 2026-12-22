<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'SI Klinik') — SI Klinik</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen">
    @php
        $currentUser = auth()->user();
        $isAdmin = $currentUser->hasRole(\App\Models\Role::ADMIN);
        $isPetugas = $currentUser->hasRole(\App\Models\Role::PETUGAS);
        $isDokter = $currentUser->hasRole(\App\Models\Role::DOKTER);
        $isPimpinan = $currentUser->hasRole(\App\Models\Role::PIMPINAN);
    @endphp

    <div id="sidebar-overlay" class="fixed inset-0 z-20 hidden bg-slate-900/50 lg:hidden"></div>

    <aside id="sidebar" class="no-print fixed inset-y-0 left-0 z-30 w-64 -translate-x-full bg-slate-900 transition-transform duration-200 lg:translate-x-0">
        <div class="flex h-16 items-center gap-3 border-b border-slate-800 px-5">
            <div class="flex h-9 w-9 items-center justify-center rounded-lg bg-teal-500 text-lg font-bold text-white">+</div>
            <div>
                <div class="text-sm font-bold tracking-wide text-white">SI KLINIK</div>
                <div class="text-[11px] text-slate-400">Manajemen Klinik</div>
            </div>
        </div>

        <nav class="flex h-[calc(100vh-4rem)] flex-col gap-1 overflow-y-auto px-3 py-4">
            <x-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')" label="Dashboard" />

            @if ($isAdmin)
                <div class="mt-4 px-3 text-[11px] font-semibold uppercase tracking-wider text-slate-500">Data Master</div>
                <x-nav-link :href="route('master.obat.index')" :active="request()->routeIs('master.obat.*')" label="Obat" class="pl-5" />
                <x-nav-link :href="route('master.layanan.index')" :active="request()->routeIs('master.layanan.*')" label="Layanan" class="pl-5" />
                <x-nav-link :href="route('master.pasien.index')" :active="request()->routeIs('master.pasien.*')" label="Pasien" class="pl-5" />
                <x-nav-link :href="route('master.dokter.index')" :active="request()->routeIs('master.dokter.*')" label="Dokter" class="pl-5" />
                <x-nav-link :href="route('master.akun.index')" :active="request()->routeIs('master.akun.*')" label="Akun Pengguna" class="pl-5" />
            @endif

            <div class="mt-4 px-3 text-[11px] font-semibold uppercase tracking-wider text-slate-500">Layanan Klinik</div>

            @if ($isPetugas || $isAdmin)
                <x-nav-link :href="route('pendaftaran.index')" :active="request()->routeIs('pendaftaran.*')" label="Pendaftaran" />
            @endif

            @if ($isDokter || $isAdmin)
                <x-nav-link :href="route('pemeriksaan.index')" :active="request()->routeIs('pemeriksaan.*')" label="Pemeriksaan" />
            @endif

            @if ($isPetugas || $isAdmin)
                <x-nav-link :href="route('transaksi.index')" :active="request()->routeIs('transaksi.*')" label="Transaksi" />
            @endif

            @if ($isPimpinan || $isAdmin)
                <x-nav-link :href="route('laporan.index')" :active="request()->routeIs('laporan.*')" label="Laporan" />
            @endif

            <div class="mt-auto rounded-lg bg-slate-800/70 p-3 text-xs text-slate-400">
                <div class="font-semibold text-slate-200">{{ $currentUser->name }}</div>
                <div class="mt-0.5">{{ $currentUser->role?->role_name }}</div>
            </div>
        </nav>
    </aside>

    <div class="lg:pl-64">
        <header class="no-print sticky top-0 z-10 flex h-16 items-center justify-between border-b border-slate-200 bg-white px-4 sm:px-6">
            <div class="flex items-center gap-3">
                <button id="sidebar-toggle" type="button" class="rounded-lg p-2 text-slate-600 hover:bg-slate-100 lg:hidden" aria-label="Buka menu">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/></svg>
                </button>
                <div>
                    <h1 class="text-base font-semibold text-slate-900">@yield('title', 'Dashboard')</h1>
                    <p class="text-xs text-slate-500">Sistem Informasi Klinik</p>
                </div>
            </div>

            <div class="flex items-center gap-3">
                <div class="hidden text-right sm:block">
                    <div class="text-sm font-medium text-slate-800">Halo, {{ $currentUser->name }}</div>
                    <div class="text-xs text-slate-500">{{ $currentUser->role?->role_name }}</div>
                </div>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="rounded-lg border border-slate-200 px-3 py-1.5 text-sm font-medium text-slate-700 hover:bg-slate-100">
                        Logout
                    </button>
                </form>
            </div>
        </header>

        <main class="mx-auto max-w-7xl px-4 py-6 sm:px-6 lg:px-8">
            @php
                $flashClasses = [
                    'success' => 'border-emerald-200 bg-emerald-50 text-emerald-800',
                    'error' => 'border-rose-200 bg-rose-50 text-rose-800',
                    'status' => 'border-sky-200 bg-sky-50 text-sky-800',
                ];
            @endphp
            @foreach ($flashClasses as $key => $classes)
                @if (session($key))
                    <div class="mb-5 rounded-xl border px-4 py-3 text-sm font-medium {{ $classes }}">
                        {{ session($key) }}
                    </div>
                @endif
            @endforeach

            @yield('content')
        </main>
    </div>

    @stack('scripts')
    <script>
        const sidebar = document.getElementById('sidebar');
        const overlay = document.getElementById('sidebar-overlay');
        const toggle = document.getElementById('sidebar-toggle');
        const closeSidebar = () => {
            sidebar.classList.add('-translate-x-full');
            overlay.classList.add('hidden');
        };
        toggle?.addEventListener('click', () => {
            sidebar.classList.remove('-translate-x-full');
            overlay.classList.remove('hidden');
        });
        overlay?.addEventListener('click', closeSidebar);
    </script>
</body>
</html>
