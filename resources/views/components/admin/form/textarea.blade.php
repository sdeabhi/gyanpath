@props([
    'name',
    'label',
    'rows' => 4,
    'value' => '',
    'required' => false,
    'placeholder' => '',
    'help' => null,
])

@php
    $id = $attributes->get('id', $name);
    $hasError = $errors->has($name);
    $classes = 'w-full rounded-sm border bg-surface px-gutter-md py-gutter-sm text-sm text-on-surface placeholder:text-on-surface-variant focus:outline-none '
        . ($hasError ? 'border-error focus:border-error' : 'border-outline-variant focus:border-primary');
@endphp

<div class="flex flex-col gap-gutter-xs">
    <label for="{{ $id }}" class="text-sm font-medium text-on-surface">
        {{ $label }}
        @if ($required)
            <span class="text-error" aria-hidden="true">*</span>
        @endif
    </label>

    <textarea
        id="{{ $id }}"
        name="{{ $name }}"
        rows="{{ $rows }}"
        placeholder="{{ $placeholder }}"
        @if ($required) required @endif
        {{ $attributes->except('id')->merge(['class' => $classes]) }}
    >{{ old($name, $value) }}</textarea>

    @if ($help && ! $hasError)
        <p class="text-xs text-on-surface-variant">{{ $help }}</p>
    @endif

    @error($name)
        <p class="text-xs text-error">{{ $message }}</p>
    @enderror
</div>
