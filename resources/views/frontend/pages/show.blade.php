<x-app-layout :seo="$seo" :categories="$categories" :show-sidebar="false">
    <div class="max-w-prose mx-auto px-gutter-md sm:px-gutter-lg py-section flex flex-col gap-gutter-lg">
        <x-breadcrumbs :items="[['label' => $pageTitle]]" />

        <header class="border-b border-outline-variant pb-gutter-md">
            <h1 class="text-2xl sm:text-[32px] sm:leading-[40px] font-bold tracking-tight text-on-surface">
                {{ $pageTitle }}
            </h1>
            @if ($pageDescription)
                <p class="mt-gutter-xs text-[15px] leading-[24px] text-on-surface-variant">
                    {{ $pageDescription }}
                </p>
            @endif
        </header>

        <article class="text-[15px] leading-[26px] text-on-surface-variant space-y-4">
            {!! nl2br(e($pageContent ?? '')) !!}
        </article>

        @if (! empty($contactEmail))
            <div class="rounded-sm border border-outline-variant bg-surface p-gutter-md text-sm text-on-surface">
                <a href="mailto:{{ $contactEmail }}" class="font-medium text-primary hover:underline">{{ $contactEmail }}</a>
            </div>
        @endif
    </div>
</x-app-layout>
