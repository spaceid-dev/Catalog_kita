@props([
    'type' => 'button',
    'href' => null,
    'variant' => 'primary',
    'class' => '',
])

@php
    $variants = [
        'primary' => 'bg-teal-800 hover:bg-teal-800/80 focus:bg-teal-800/80 border border-transparent text-white',
        'secondary' => 'hover:border-teal-700 hover:bg-teal-700 border-teal-800 border-2 text-slate-800 hover:text-white',
        'tertiary' => 'bg-teal-50 hover:bg-teal-50/80',
    ];
    $baseClasses = 'rounded-lg px-6 py-2.5 text-center font-medium transition-colors duration-300 focus:outline-hidden';
    $classes = trim($baseClasses . ' ' . ($variants[$variant] ?? $variants['primary']) . ' ' . $class);
@endphp

@if ($href)
    <a href="{{ $href }}" {{ $attributes->merge(['class' => $classes]) }}>
        {{ $slot }}
    </a>
@else
    <button type="{{ $type }}" {{ $attributes->merge(['class' => $classes]) }}>
        {{ $slot }}
    </button>
@endif
