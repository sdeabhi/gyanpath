@props(['status', 'label' => null])

@php
    $value = $status instanceof \BackedEnum ? $status->value : (string) $status;
    $display = $label ?? ucfirst($value);

    $classes = match (strtolower($value)) {
        'published', 'active', 'correct', 'yes' => 'bg-success-container text-on-success-container',
        'draft', 'medium', 'editor' => 'bg-warning-container text-on-warning-container',
        'archived', 'inactive', 'hard', 'incorrect', 'no' => 'bg-error-container text-on-error-container',
        'admin' => 'bg-primary text-on-primary',
        default => 'bg-surface-container text-on-secondary-container',
    };
@endphp

<span {{ $attributes->merge(['class' => "inline-flex items-center px-gutter-sm py-gutter-xs rounded-full text-xs font-medium whitespace-nowrap {$classes}"]) }}>
    {{ $display }}
</span>
