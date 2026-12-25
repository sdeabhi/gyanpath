@props([
    'name',
    'label',
    'type' => 'text',
    'value' => '',
    'required' => false,
    'placeholder' => '',
    'help' => null,
])

@php
    $id = $attributes->get('id', $name);
    $hasError = $errors->has($name);
    $inputClasses = 'w-full min-h-[42px] rounded-sm border bg-surface px-gutter-md py-gutter-xs text-sm text-on-surface placeholder:text-on-surface-variant focus:outline-none '
        . ($hasError ? 'border-error focus:border-error' : 'border-outline-variant focus:border-primary');
@endphp

<div class="flex flex-col gap-gutter-xs">
    <label for="{{ $id }}" class="text-sm font-medium text-on-surface">
        {{ $label }}
        @if ($required)
            <span class="text-error" aria-hidden="true">*</span>
        @endif
    </label>

    <input
        id="{{ $id }}"
        name="{{ $name }}"
        type="{{ $type }}"
        value="{{ old($name, $value) }}"
        placeholder="{{ $placeholder }}"
        @if ($required) required @endif
        {{ $attributes->except('id')->merge(['class' => $inputClasses]) }}
    >

    @if ($help && ! $hasError)
        <p class="text-xs text-on-surface-variant">{{ $help }}</p>
    @endif

    @error($name)
        <p class="text-xs text-error">{{ $message }}</p>
    @enderror
</div>
