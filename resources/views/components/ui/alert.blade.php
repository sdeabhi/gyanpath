@props(['variant' => 'info'])

@php
    $styles = match ($variant) {
        'error' => 'bg-error-container text-on-error-container border-error/30',
        'success' => 'bg-success-container text-on-success-container border-success/30',
        'warning' => 'bg-warning-container text-on-warning-container border-warning/30',
        default => 'bg-surface-container text-on-surface border-outline-variant',
    };
@endphp

<div role="alert" {{ $attributes->merge(['class' => "rounded-sm border p-gutter-md text-sm {$styles}"]) }}>
    {{ $slot }}
</div>
