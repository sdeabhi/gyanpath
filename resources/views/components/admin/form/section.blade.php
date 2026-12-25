@props(['title', 'subtitle' => null])

<section {{ $attributes->merge(['class' => 'rounded-sm border border-outline-variant bg-surface p-gutter-lg flex flex-col gap-gutter-md']) }}>
    <div class="border-b border-outline-variant pb-gutter-sm">
        <h2 class="text-base font-semibold text-on-surface">{{ $title }}</h2>
        @if ($subtitle)
            <p class="text-xs text-on-surface-variant mt-0.5">{{ $subtitle }}</p>
        @endif
    </div>

    {{ $slot }}
</section>
