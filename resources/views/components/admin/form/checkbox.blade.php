@props([
    'name',
    'label',
    'checked' => false,
    'help' => null,
])

@php
    $id = $attributes->get('id', $name);
    $isChecked = (bool) old($name, $checked);
@endphp

<div class="flex items-start gap-gutter-sm">
    <input
        id="{{ $id }}"
        name="{{ $name }}"
        type="checkbox"
        value="1"
        @checked($isChecked)
        {{ $attributes->except('id')->merge(['class' => 'mt-0.5 h-4 w-4 rounded-sm border-outline-variant text-primary']) }}
    >
    <div>
        <label for="{{ $id }}" class="text-sm font-medium text-on-surface cursor-pointer">{{ $label }}</label>
        @if ($help)
            <p class="text-xs text-on-surface-variant">{{ $help }}</p>
        @endif
    </div>
</div>
