@props([
    'variant' => 'primary',
    'href' => null,
    'icon' => null,
    'iconPosition' => 'left',
    'type' => 'button',
])

@php
    $base = 'inline-flex items-center justify-center gap-gutter-sm min-h-[44px] px-gutter-lg py-gutter-sm rounded-sm text-sm font-semibold cursor-pointer';
    $variants = [
        'primary' => 'bg-primary text-on-primary hover:opacity-90',
        'secondary' => 'bg-surface border border-outline-variant text-on-surface hover:bg-surface-container',
        'compact' => 'min-h-10 px-gutter-md py-gutter-xs rounded-sm bg-primary text-on-primary text-[13px] font-medium hover:opacity-90',
    ];
    $classes = $base . ' ' . ($variants[$variant] ?? $variants['primary']);
@endphp

@if ($href)
    <a href="{{ $href }}" {{ $attributes->merge(['class' => $classes]) }}>
        @if ($icon && $iconPosition === 'left')
            <span class="material-symbols-outlined text-[18px]" aria-hidden="true">{{ $icon }}</span>
        @endif
        <span>{{ $slot }}</span>
        @if ($icon && $iconPosition === 'right')
            <span class="material-symbols-outlined text-[18px]" aria-hidden="true">{{ $icon }}</span>
        @endif
    </a>
@else
    <button type="{{ $type }}" {{ $attributes->merge(['class' => $classes]) }}>
        @if ($icon && $iconPosition === 'left')
            <span class="material-symbols-outlined text-[18px]" aria-hidden="true">{{ $icon }}</span>
        @endif
        <span>{{ $slot }}</span>
        @if ($icon && $iconPosition === 'right')
            <span class="material-symbols-outlined text-[18px]" aria-hidden="true">{{ $icon }}</span>
        @endif
    </button>
@endif
