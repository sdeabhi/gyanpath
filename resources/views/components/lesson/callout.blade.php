@props([
    'title',
    'variant' => 'info',
    'icon' => null,
])

@php
    $styles = match ($variant) {
        'warning' => 'bg-warning-container text-on-warning-container',
        default => 'bg-surface-low border border-outline-variant text-on-surface',
    };
@endphp

<section {{ $attributes->merge(['class' => "rounded-sm p-gutter-md sm:p-gutter-lg flex flex-col gap-gutter-xs {$styles}"]) }}>
    <div class="flex items-center gap-gutter-xs text-sm font-semibold">
        @if ($icon)
            <span class="material-symbols-outlined text-[20px]" aria-hidden="true">{{ $icon }}</span>
        @endif
        <h2>{{ $title }}</h2>
    </div>
    <div class="text-[15px] leading-[24px]">
        {{ $slot }}
    </div>
</section>
