@props(['amount' => 0])

<span {{ $attributes->merge(['class' => 'tabular-nums']) }}>Rp {{ number_format((float) $amount, 0, ',', '.') }}</span>
