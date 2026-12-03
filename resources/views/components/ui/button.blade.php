@props([
    'variant' => 'primary',
    'size' => 'md',
    'type' => 'button',
    'href' => null,
])

@php
    $base = 'inline-flex items-center justify-center gap-2 font-medium rounded-xl transition-colors duration-150 focus:outline-none focus:ring-2 focus:ring-primary/30 disabled:opacity-50 disabled:cursor-not-allowed cursor-pointer';

    $variants = [
        'primary' => 'bg-primary text-white hover:bg-primary-hover shadow-xs',
        'secondary' => 'bg-white text-ink border border-line hover:bg-sage/40',
        'forest' => 'bg-forest text-white hover:bg-forest-dark shadow-xs',
        'danger' => 'bg-red-600 text-white hover:bg-red-700 shadow-xs',
        'terracotta' => 'bg-terracotta text-white hover:opacity-90 shadow-xs',
        'ghost' => 'text-ink hover:bg-sage/50',
    ];

    $sizes = [
        'sm' => 'px-3 py-1.5 text-xs',
        'md' => 'px-4 py-2.5 text-sm',
        'lg' => 'px-5 py-3 text-sm',
    ];

    $classes = $base . ' ' . ($variants[$variant] ?? $variants['primary']) . ' ' . ($sizes[$size] ?? $sizes['md']);
@endphp

@if($href)
    <a href="{{ $href }}" {{ $attributes->merge(['class' => $classes]) }}>
        {{ $slot }}
    </a>
@else
    <button type="{{ $type }}" {{ $attributes->merge(['class' => $classes]) }}>
        {{ $slot }}
    </button>
@endif
