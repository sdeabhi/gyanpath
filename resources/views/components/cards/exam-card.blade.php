@props(['title', 'subtitle', 'href' => '#'])

<a
    href="{{ $href }}"
    class="p-gutter-md rounded-sm border border-outline-variant bg-background hover:border-primary flex flex-col gap-gutter-xs"
>
    <span class="text-[16px] leading-[24px] font-semibold text-on-surface">{{ $title }}</span>
    <span class="text-xs font-medium text-on-surface-variant tabular-nums">{{ $subtitle }}</span>
</a>
