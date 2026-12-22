@php
    $tabs = [
        'master.obat.*' => ['Obat', route('master.obat.index')],
        'master.layanan.*' => ['Layanan', route('master.layanan.index')],
        'master.pasien.*' => ['Pasien', route('master.pasien.index')],
        'master.dokter.*' => ['Dokter', route('master.dokter.index')],
        'master.akun.*' => ['Akun Pengguna', route('master.akun.index')],
    ];
@endphp

<div class="mb-6 flex flex-wrap gap-2 border-b border-slate-200 pb-3">
    @foreach ($tabs as $pattern => [$label, $url])
        <a href="{{ $url }}" class="rounded-lg px-4 py-2 text-sm font-semibold transition {{ request()->routeIs($pattern) ? 'bg-teal-600 text-white shadow-sm' : 'bg-white text-slate-600 ring-1 ring-slate-200 hover:bg-slate-50' }}">
            {{ $label }}
        </a>
    @endforeach
</div>
