<x-app-layout :seo="$seo" :categories="$categories">
    <x-slot:breadcrumbs>
        <x-breadcrumbs :items="[['label' => __('nav.categories')]]" />
    </x-slot:breadcrumbs>

    <h1 class="text-2xl font-bold text-on-surface mb-gutter-lg">{{ __('nav.categories') }}</h1>

    <div class="space-y-8">
        @forelse ($categories as $category)
            <section class="rounded-sm border border-outline-variant bg-surface p-gutter-lg">
                <div class="flex items-center justify-between gap-gutter-md mb-gutter-sm">
                    <h2 class="text-lg font-semibold text-on-surface">
                        <a href="{{ route('categories.show', $category->slug) }}" class="hover:text-primary">
                            {{ $category->name }}
                        </a>
                    </h2>
                    <a href="{{ route('categories.show', $category->slug) }}" class="text-xs font-semibold text-primary hover:underline">
                        {{ __('messages.view_all') }}
                    </a>
                </div>

                @if ($category->description)
                    <p class="text-sm text-on-surface-variant mb-gutter-md">{{ $category->description }}</p>
                @endif

                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-gutter-sm">
                    @foreach ($category->subjects as $subject)
                        <a
                            href="{{ route('subjects.show', $subject->slug) }}"
                            class="block rounded-sm border border-outline-variant bg-surface-low px-gutter-md py-gutter-sm text-sm font-medium text-on-surface hover:border-primary hover:text-primary"
                        >
                            {{ $subject->name }}
                        </a>
                    @endforeach
                </div>
            </section>
        @empty
            <x-ui.empty-state />
        @endforelse
    </div>
</x-app-layout>
