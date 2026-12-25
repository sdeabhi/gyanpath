@props([
    'submitLabel' => null,
    'cancelHref' => null,
])

<div class="flex flex-wrap items-center justify-end gap-gutter-sm pt-gutter-md border-t border-outline-variant">
    @if ($cancelHref)
        <x-ui.button :href="$cancelHref" variant="secondary">
            {{ __('admin.actions.cancel') }}
        </x-ui.button>
    @endif

    <x-ui.button type="submit" variant="primary" icon="save">
        {{ $submitLabel ?? __('admin.actions.save') }}
    </x-ui.button>
</div>
