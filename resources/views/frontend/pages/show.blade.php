<x-app-layout :seo="$seo" :categories="$categories" :show-sidebar="false">
    <div class="max-w-prose mx-auto px-gutter-md sm:px-gutter-lg py-section flex flex-col gap-gutter-lg">
        <x-breadcrumbs :items="[['label' => $pageTitle]]" />

        <header class="border-b border-outline-variant pb-gutter-md">
            <h1 class="text-2xl sm:text-[32px] sm:leading-[40px] font-bold tracking-tight text-on-surface">
                {{ $pageTitle }}
            </h1>
            <p class="mt-gutter-xs text-[15px] leading-[24px] text-on-surface-variant">
                {{ $pageDescription }}
            </p>
        </header>

        <div class="flex flex-col gap-gutter-lg">
            @foreach ($sections as $section)
                <section class="flex flex-col gap-gutter-xs">
                    <h2 class="text-lg font-semibold text-on-surface">{{ $section['heading'] }}</h2>
                    <p class="text-[15px] leading-[24px] text-on-surface-variant">{{ $section['body'] }}</p>
                </section>
            @endforeach
        </div>
    </div>
</x-app-layout>
