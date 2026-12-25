@props([
    'title',
    'subtitle' => null,
    'actionLabel' => null,
    'actionHref' => null,
])

<div {{ $attributes->merge(['class' => 'flex items-end justify-between gap-gutter-md mb-gutter-lg']) }}>
    <div>
        <h2 class="text-2xl sm:text-[32px] sm:leading-[40px] font-bold tracking-tight text-on-surface">
            {{ $title }}
        </h2>
        @if ($subtitle)
            <p class="text-[15px] leading-[24px] text-on-surface-variant mt-gutter-xs">
                {{ $subtitle }}
            </p>
        @endif
    </div>

    @if ($actionLabel && $actionHref)
        <a href="{{ $actionHref }}" class="text-sm font-semibold text-primary hover:underline shrink-0">
            {{ $actionLabel }}
        </a>
    @endif
</div>
