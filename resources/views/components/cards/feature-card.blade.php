@props(['icon', 'title', 'description'])

<div class="p-gutter-md rounded-sm border border-outline-variant flex flex-col gap-gutter-xs bg-surface">
    <span class="material-symbols-outlined text-primary text-[22px]" aria-hidden="true">{{ $icon }}</span>
    <h3 class="text-[16px] leading-[24px] font-semibold text-on-surface">{{ $title }}</h3>
    <p class="text-sm text-on-surface-variant">{{ $description }}</p>
</div>
