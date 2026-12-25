@props(['title', 'subtitle' => null])

<div {{ $attributes->merge(['class' => 'mb-gutter-lg flex flex-col sm:flex-row sm:items-center sm:justify-between gap-gutter-sm border-b border-outline-variant pb-gutter-md']) }}>
    <div>
        <h1 class="text-2xl font-bold tracking-tight text-on-surface">{{ $title }}</h1>
        @if ($subtitle)
            <p class="text-sm text-on-surface-variant mt-gutter-xs">{{ $subtitle }}</p>
        @endif
    </div>

    @isset($actions)
        <div class="flex flex-wrap items-center gap-gutter-sm">
            {{ $actions }}
        </div>
    @endisset
</div>
