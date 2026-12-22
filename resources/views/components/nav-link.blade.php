@props(['href', 'active' => false, 'label'])

<a href="{{ $href }}" {{ $attributes->merge(['class' => 'flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm font-medium transition '.($active ? 'bg-teal-600 text-white shadow-sm' : 'text-slate-300 hover:bg-slate-800 hover:text-white')]) }}>
    <span class="h-2 w-2 shrink-0 rounded-full {{ $active ? 'bg-white' : 'bg-teal-400/70' }}"></span>
    <span>{{ $label }}</span>
</a>
