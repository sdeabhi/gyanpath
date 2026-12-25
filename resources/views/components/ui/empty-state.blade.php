@props([
    'message' => null,
    'icon' => 'menu_book',
])

<div {{ $attributes->merge(['class' => 'rounded-sm border border-dashed border-outline-variant bg-surface-low p-gutter-lg text-center flex flex-col items-center gap-gutter-xs']) }}>
    @if ($icon)
        <span class="material-symbols-outlined text-[24px] text-on-surface-variant" aria-hidden="true">{{ $icon }}</span>
    @endif
    <p class="text-sm text-on-surface-variant">
        {{ $message ?? __('messages.no_content_yet') }}
    </p>
</div>
