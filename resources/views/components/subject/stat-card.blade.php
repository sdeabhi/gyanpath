@props(['label', 'value'])

<div class="rounded-sm border border-outline-variant bg-surface-low px-gutter-md py-gutter-sm">
    <div class="text-xs font-medium text-on-surface-variant">{{ $label }}</div>
    <div class="mt-0.5 text-[15px] font-semibold text-on-surface tabular-nums">{{ $value }}</div>
</div>
