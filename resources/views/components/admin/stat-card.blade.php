@props([
    'label',
    'value',
    'icon' => 'analytics',
    'meta' => null,
    'href' => null,
])

@php
    $classes = 'h-full rounded-sm border border-outline-variant bg-surface p-gutter-md flex flex-col justify-between gap-gutter-sm';
    if ($href) {
        $classes .= ' hover:border-primary';
    }
@endphp

@if ($href)
    <a href="{{ $href }}" {{ $attributes->merge(['class' => $classes]) }}>
        <div class="flex items-center justify-between gap-gutter-xs">
            <span class="text-xs font-medium text-on-surface-variant">{{ $label }}</span>
            <span class="material-symbols-outlined text-[20px] text-primary" aria-hidden="true">{{ $icon }}</span>
        </div>
        <div>
            <div class="text-2xl font-bold text-on-surface tabular-nums">{{ $value }}</div>
            @if ($meta)
                <p class="text-xs text-on-surface-variant mt-0.5 tabular-nums">{{ $meta }}</p>
            @endif
        </div>
    </a>
@else
    <div {{ $attributes->merge(['class' => $classes]) }}>
        <div class="flex items-center justify-between gap-gutter-xs">
            <span class="text-xs font-medium text-on-surface-variant">{{ $label }}</span>
            <span class="material-symbols-outlined text-[20px] text-primary" aria-hidden="true">{{ $icon }}</span>
        </div>
        <div>
            <div class="text-2xl font-bold text-on-surface tabular-nums">{{ $value }}</div>
            @if ($meta)
                <p class="text-xs text-on-surface-variant mt-0.5 tabular-nums">{{ $meta }}</p>
            @endif
        </div>
    </div>
@endif
