@props([
    'name',
    'label',
    'options' => [],
    'selected' => null,
    'required' => false,
    'placeholder' => null,
    'help' => null,
])

@php
    $id = $attributes->get('id', $name);
    $current = (string) old($name, $selected instanceof \BackedEnum ? $selected->value : $selected);
    $hasError = $errors->has($name);
    $classes = 'w-full min-h-[42px] rounded-sm border bg-surface px-gutter-md py-gutter-xs text-sm text-on-surface focus:outline-none '
        . ($hasError ? 'border-error focus:border-error' : 'border-outline-variant focus:border-primary');
@endphp

<div class="flex flex-col gap-gutter-xs">
    <label for="{{ $id }}" class="text-sm font-medium text-on-surface">
        {{ $label }}
        @if ($required)
            <span class="text-error" aria-hidden="true">*</span>
        @endif
    </label>

    <select
        id="{{ $id }}"
        name="{{ $name }}"
        @if ($required) required @endif
        {{ $attributes->except('id')->merge(['class' => $classes]) }}
    >
        @if ($placeholder !== null)
            <option value="">{{ $placeholder }}</option>
        @endif

        @foreach ($options as $optionValue => $optionLabel)
            <option value="{{ $optionValue }}" @selected($current === (string) $optionValue)>
                {{ $optionLabel }}
            </option>
        @endforeach
    </select>

    @if ($help && ! $hasError)
        <p class="text-xs text-on-surface-variant">{{ $help }}</p>
    @endif

    @error($name)
        <p class="text-xs text-error">{{ $message }}</p>
    @enderror
</div>
