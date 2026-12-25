<x-app-layout :seo="$seo" :categories="$categories" :show-sidebar="false">
    <section class="max-w-[1440px] mx-auto px-gutter-lg py-gutter-xl">
        <x-breadcrumbs :items="array_values(array_filter([
            ['label' => __('nav.all_subjects'), 'url' => $activeCategory ? route('subjects.index') : null],
            $activeCategory ? ['label' => $activeCategory->name] : null,
        ]))" />

        <div class="flex flex-col md:flex-row md:items-end justify-between gap-gutter-md mb-gutter-lg">
            <div>
                <h1 class="text-2xl sm:text-[32px] sm:leading-[40px] font-bold tracking-tight text-on-surface">
                    {{ $activeCategory ? $activeCategory->name : __('nav.all_subjects') }}
                </h1>
                <p class="text-[15px] leading-[24px] text-on-surface-variant mt-gutter-xs">
                    Structured chapters, topic-wise notes, and bilingual practice sets.
                </p>
            </div>

            <span class="inline-flex items-center px-gutter-md py-gutter-xs rounded-full bg-surface-container text-xs font-medium text-on-secondary-container tabular-nums w-fit">
                {{ $subjects->count() }} {{ $subjects->count() === 1 ? 'Subject' : 'Subjects' }}
            </span>
        </div>

        {{-- Category Filter Pills & Quick Search --}}
        <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-gutter-md mb-gutter-xl">
            <nav aria-label="Filter subjects by category" class="flex flex-wrap items-center gap-gutter-xs">
                <a
                    href="{{ route('subjects.index') }}"
                    class="min-h-[38px] inline-flex items-center px-gutter-md py-gutter-xs rounded-full text-xs font-medium border {{ ! $activeCategory ? 'bg-primary text-on-primary border-primary' : 'bg-surface text-on-surface border-outline-variant hover:border-primary hover:text-primary' }}"
                >
                    All
                </a>
                @foreach ($categories as $category)
                    <a
                        href="{{ route('subjects.index', ['category' => $category->slug]) }}"
                        class="min-h-[38px] inline-flex items-center px-gutter-md py-gutter-xs rounded-full text-xs font-medium border {{ $activeCategory && $activeCategory->id === $category->id ? 'bg-primary text-on-primary border-primary' : 'bg-surface text-on-surface border-outline-variant hover:border-primary hover:text-primary' }}"
                    >
                        {{ $category->name }}
                    </a>
                @endforeach
            </nav>

            <form method="GET" action="{{ route('subjects.index') }}" role="search" class="flex items-center gap-gutter-xs w-full lg:w-72">
                @if ($activeCategory)
                    <input type="hidden" name="category" value="{{ $activeCategory->slug }}">
                @endif
                <label for="subject-search" class="sr-only">{{ __('nav.search') }}</label>
                <input
                    id="subject-search"
                    type="search"
                    name="q"
                    value="{{ $search }}"
                    placeholder="Filter subjects..."
                    class="flex-1 min-h-[40px] rounded-sm border border-outline-variant bg-surface px-gutter-md text-sm text-on-surface placeholder:text-on-surface-variant focus:border-primary focus:outline-none"
                >
                <button
                    type="submit"
                    aria-label="{{ __('nav.search') }}"
                    class="inline-flex items-center justify-center min-h-[40px] min-w-[40px] rounded-sm bg-primary text-on-primary hover:opacity-90 cursor-pointer"
                >
                    <span class="material-symbols-outlined text-[18px]" aria-hidden="true">search</span>
                </button>
            </form>
        </div>

        {{-- 4-Column Subject Cards Grid (same component as Homepage) --}}
        @if ($subjects->isNotEmpty())
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-gutter-md items-stretch">
                @foreach ($subjects as $subject)
                    <x-cards.subject-card :subject="$subject" />
                @endforeach
            </div>
        @else
            <x-ui.empty-state :message="__('messages.no_results')" icon="search" />
        @endif
    </section>
</x-app-layout>
