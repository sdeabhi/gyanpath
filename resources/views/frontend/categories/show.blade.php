<x-app-layout :seo="$seo" :categories="$categories">
    <x-slot:breadcrumbs>
        <x-breadcrumbs :items="[
            ['label' => __('nav.categories'), 'url' => route('categories.index')],
            ['label' => $category->name],
        ]" />
    </x-slot:breadcrumbs>

    <header class="mb-gutter-lg pb-gutter-md border-b border-outline-variant">
        <h1 class="text-2xl sm:text-[32px] sm:leading-[40px] font-bold text-on-surface">{{ $category->name }}</h1>
        @if ($category->description)
            <p class="mt-gutter-xs text-[15px] leading-[24px] text-on-surface-variant">{{ $category->description }}</p>
        @endif
    </header>

    @if ($subjects->isNotEmpty())
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-gutter-md items-stretch">
            @foreach ($subjects as $subject)
                <x-cards.subject-card :subject="$subject" />
            @endforeach
        </div>
    @else
        <x-ui.empty-state />
    @endif
</x-app-layout>
