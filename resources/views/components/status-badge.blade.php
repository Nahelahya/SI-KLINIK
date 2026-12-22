@props(['status' => ''])

@php
    $classes = match ($status) {
        'Lunas' => 'bg-emerald-50 text-emerald-700 ring-emerald-200',
        'Menunggu Pembayaran' => 'bg-amber-50 text-amber-700 ring-amber-200',
        'Menunggu Pemeriksaan' => 'bg-sky-50 text-sky-700 ring-sky-200',
        'Dibatalkan' => 'bg-rose-50 text-rose-700 ring-rose-200',
        'aktif' => 'bg-emerald-50 text-emerald-700 ring-emerald-200',
        'nonaktif' => 'bg-slate-100 text-slate-600 ring-slate-200',
        default => 'bg-slate-100 text-slate-700 ring-slate-200',
    };
@endphp

<span {{ $attributes->merge(['class' => 'inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-semibold ring-1 ring-inset '.$classes]) }}>
    {{ $status }}
</span>
