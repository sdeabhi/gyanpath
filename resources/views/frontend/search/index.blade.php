<x-app-layout :seo="$seo" :categories="$categories">
    <x-slot:breadcrumbs>
        <x-breadcrumbs :items="[['label' => __('nav.search')]]" />
    </x-slot:breadcrumbs>

    <h1 class="text-2xl font-bold text-on-surface mb-gutter-md">
        {{ $query !== '' ? __('messages.search_results_for', ['query' => $query]) : __('nav.search') }}
    </h1>

    <div class="mb-gutter-lg max-w-xl">
        <x-search-box variant="hero" />
    </div>

    @if ($query !== '')
        @if ($subjects->isEmpty() && $lessons->isEmpty())
            <x-ui.empty-state :message="__('messages.no_results')" icon="search" />
        @else
            @if ($subjects->isNotEmpty())
                <section class="mb-gutter-xl">
                    <h2 class="text-lg font-semibold text-on-surface mb-gutter-sm">{{ __('nav.subjects') }}</h2>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-gutter-sm">
                        @foreach ($subjects as $subject)
                            <a href="{{ route('subjects.show', $subject->slug) }}" class="block rounded-sm border border-outline-variant bg-surface p-gutter-md hover:border-primary">
                                <div class="font-medium text-primary">{{ $subject->name }}</div>
                            </a>
                        @endforeach
                    </div>
                </section>
            @endif

            @if ($lessons->isNotEmpty())
                <section>
                    <h2 class="text-lg font-semibold text-on-surface mb-gutter-sm">{{ __('nav.related_lessons') }}</h2>
                    <div class="divide-y divide-outline-variant border border-outline-variant rounded-sm bg-surface">
                        @foreach ($lessons as $lesson)
                            <a href="{{ route('lessons.show', $lesson->slug) }}" class="block p-gutter-md hover:bg-surface-low">
                                <div class="font-medium text-primary">{{ $lesson->title }}</div>
                                @if ($lesson->summary)
                                    <p class="mt-1 text-sm text-on-surface-variant">{{ $lesson->summary }}</p>
                                @endif
                            </a>
                        @endforeach
                    </div>
                    <div class="mt-gutter-md">
                        <x-ui.pagination :paginator="$lessons" :show-per-page="false" />
                    </div>
                </section>
            @endif
        @endif
    @endif
</x-app-layout>
