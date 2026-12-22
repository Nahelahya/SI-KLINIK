<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk — SI Klinik</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-white">
    <div class="grid min-h-screen lg:grid-cols-2">
        <div class="relative hidden flex-col justify-between bg-slate-900 p-12 text-white lg:flex">
            <div class="flex items-center gap-3">
                <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-teal-500 text-2xl font-bold">+</div>
                <span class="text-lg font-bold tracking-wide">SI KLINIK</span>
            </div>

            <div class="max-w-md space-y-5">
                <p class="text-xs font-semibold uppercase tracking-[0.2em] text-teal-400">Sistem Informasi Klinik</p>
                <h1 class="text-4xl font-bold leading-tight">Layanan terintegrasi untuk klinik yang lebih tertata.</h1>
                <p class="text-base leading-relaxed text-slate-300">
                    Layanan terintegrasi pendaftaran, pemeriksaan dokter, resep, transaksi, dan laporan berbasis tanggal.
                </p>
                <div class="grid grid-cols-2 gap-3 pt-4 text-sm text-slate-300">
                    <div class="rounded-lg border border-slate-700 bg-slate-800/60 px-3 py-2">Pendaftaran &amp; Kunjungan</div>
                    <div class="rounded-lg border border-slate-700 bg-slate-800/60 px-3 py-2">Pemeriksaan &amp; Resep</div>
                    <div class="rounded-lg border border-slate-700 bg-slate-800/60 px-3 py-2">Pembayaran &amp; Struk</div>
                    <div class="rounded-lg border border-slate-700 bg-slate-800/60 px-3 py-2">Laporan Harian/Bulanan/Tahunan</div>
                </div>
            </div>

            <p class="text-xs text-slate-500">© {{ now()->year }} SI Klinik · Manajemen Klinik</p>
        </div>

        <div class="flex flex-col justify-center px-6 py-12 sm:px-12 lg:px-20">
            <div class="mx-auto w-full max-w-md">
                <div class="mb-8 lg:hidden">
                    <span class="text-lg font-bold text-slate-900">SI KLINIK</span>
                </div>
                <h2 class="text-3xl font-bold text-slate-900">Silakan Masuk</h2>
                <p class="mt-2 text-sm text-slate-500">Gunakan akun Admin, Petugas, Dokter, atau Pimpinan</p>

                @if (session('status'))
                    <div class="mt-5 rounded-lg border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800">
                        {{ session('status') }}
                    </div>
                @endif

                <form method="POST" action="{{ route('login') }}" class="mt-8 space-y-5">
                    @csrf

                    <x-field label="Username" name="username" :required="true">
                        <input id="username" name="username" type="text" value="{{ old('username') }}" placeholder="petugas_kasir" autocomplete="username" required autofocus
                            class="w-full rounded-lg border border-slate-300 bg-white px-3.5 py-2.5 text-sm text-slate-900 outline-none transition focus:border-teal-500 focus:ring-2 focus:ring-teal-500/20 @error('username') border-rose-400 @enderror">
                    </x-field>

                    <x-field label="Password" name="password" :required="true">
                        <input id="password" name="password" type="password" autocomplete="current-password" required
                            class="w-full rounded-lg border border-slate-300 bg-white px-3.5 py-2.5 text-sm text-slate-900 outline-none transition focus:border-teal-500 focus:ring-2 focus:ring-teal-500/20 @error('password') border-rose-400 @enderror">
                    </x-field>

                    <label class="flex items-center gap-2 text-sm text-slate-600">
                        <input id="show-password" type="checkbox" class="rounded border-slate-300 text-teal-600 focus:ring-teal-500">
                        Tampilkan password
                    </label>

                    <button type="submit" class="w-full rounded-lg bg-teal-600 px-4 py-3 text-sm font-semibold text-white transition hover:bg-teal-700 focus:outline-none focus:ring-2 focus:ring-teal-500 focus:ring-offset-2">
                        MASUK
                    </button>
                </form>

                <div class="mt-8 rounded-xl border border-slate-200 bg-slate-50 p-4">
                    <div class="text-xs font-semibold uppercase tracking-wide text-slate-500">Akun Demo</div>
                    <div class="mt-2 grid grid-cols-2 gap-2 text-xs">
                        <button type="button" class="demo-account rounded-lg border border-slate-200 bg-white px-2.5 py-2 text-left hover:border-teal-400" data-username="admin" data-password="admin123">
                            <span class="block font-semibold text-slate-800">Admin</span>
                            <span class="text-slate-500">admin / admin123</span>
                        </button>
                        <button type="button" class="demo-account rounded-lg border border-slate-200 bg-white px-2.5 py-2 text-left hover:border-teal-400" data-username="kasir" data-password="kasir123">
                            <span class="block font-semibold text-slate-800">Petugas/Kasir</span>
                            <span class="text-slate-500">kasir / kasir123</span>
                        </button>
                        <button type="button" class="demo-account rounded-lg border border-slate-200 bg-white px-2.5 py-2 text-left hover:border-teal-400" data-username="dokter" data-password="dokter123">
                            <span class="block font-semibold text-slate-800">Dokter</span>
                            <span class="text-slate-500">dokter / dokter123</span>
                        </button>
                        <button type="button" class="demo-account rounded-lg border border-slate-200 bg-white px-2.5 py-2 text-left hover:border-teal-400" data-username="pimpinan" data-password="pimpinan123">
                            <span class="block font-semibold text-slate-800">Pimpinan</span>
                            <span class="text-slate-500">pimpinan / pimpinan123</span>
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        document.getElementById('show-password')?.addEventListener('change', (event) => {
            document.getElementById('password').type = event.target.checked ? 'text' : 'password';
        });

        document.querySelectorAll('.demo-account').forEach((button) => {
            button.addEventListener('click', () => {
                document.getElementById('username').value = button.dataset.username;
                document.getElementById('password').value = button.dataset.password;
            });
        });
    </script>
</body>
</html>
