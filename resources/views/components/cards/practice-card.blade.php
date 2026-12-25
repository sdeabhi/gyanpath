@props([
    'badge',
    'title',
    'description',
    'ctaLabel',
    'ctaHref' => '#',
    'primary' => false,
])

<article class="h-full bg-surface border border-outline-variant rounded-sm p-gutter-lg flex flex-col justify-between gap-gutter-md">
    <div class="flex flex-col gap-gutter-xs">
        <span class="text-xs font-medium text-primary">{{ $badge }}</span>
        <h3 class="text-[16px] leading-[24px] font-semibold text-on-surface">{{ $title }}</h3>
        <p class="text-sm text-on-surface-variant">{{ $description }}</p>
    </div>

    <x-ui.button :href="$ctaHref" :variant="$primary ? 'primary' : 'secondary'" class="w-fit">
        {{ $ctaLabel }}
    </x-ui.button>
</article>
