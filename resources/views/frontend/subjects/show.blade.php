<x-app-layout :seo="$seo" :categories="$categories" :active-subject="$subject">
    <x-slot:breadcrumbs>
        <x-breadcrumbs :items="[
            ['label' => __('nav.subjects'), 'url' => route('categories.index')],
            ['label' => $subject->name],
        ]" />
    </x-slot:breadcrumbs>

    <div class="flex flex-col gap-gutter-lg">
        {{-- Subject Tutorial Header --}}
        <header class="flex flex-col gap-gutter-md">
            <div>
                <h1 class="text-2xl sm:text-[32px] sm:leading-[40px] font-bold tracking-tight text-on-surface">
                    {{ $subject->name }} {{ __('messages.subject.tutorial_suffix') }}
                </h1>
                @if ($subject->description)
                    <p class="mt-gutter-xs text-[15px] leading-[24px] text-on-surface-variant">
                        {{ $subject->description }}
                    </p>
                @endif
            </div>

            {{-- 4-Stat Summary Row --}}
            <div class="grid grid-cols-2 sm:grid-cols-4 gap-gutter-sm">
                <x-subject.stat-card :label="__('nav.chapters')" :value="$stats['chapters']" />
                <x-subject.stat-card :label="__('admin.nav.lessons')" :value="$stats['lessons']" />
                <x-subject.stat-card :label="__('messages.subject.difficulty')" :value="__('messages.subject.basic_to_pro')" />
                <x-subject.stat-card :label="__('messages.subject.study_time')" :value="'~' . max(1, (int) ceil($stats['minutes'] / 60)) . 'h'" />
            </div>

            {{-- Start Learning + Chapter Filter --}}
            <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-gutter-sm">
                <x-ui.button
                    :href="$firstLesson ? route('lessons.show', $firstLesson->slug) : '#chapter-directory'"
                    variant="primary"
                    icon="arrow_forward"
                    icon-position="right"
                    class="shrink-0"
                >
                    {{ __('messages.start_learning') }}
                </x-ui.button>

                <div class="flex-1">
                    <label for="chapter-filter" class="sr-only">Filter chapters or topics</label>
                    <input
                        id="chapter-filter"
                        type="search"
                        placeholder="{{ __('messages.subject.filter_placeholder') }}"
                        class="w-full min-h-[44px] px-gutter-md rounded-sm border border-outline-variant bg-surface text-sm text-on-surface placeholder:text-on-surface-variant focus:border-primary focus:outline-none"
                    >
                </div>
            </div>
        </header>

        {{-- Non-intrusive Notice Placeholder --}}
        <x-ad-slot label="Study Notice" dimensions="728×90 Leaderboard Placeholder" />

        {{-- Chapter Directory --}}
        <section id="chapter-directory" class="flex flex-col gap-gutter-md">
            <div class="flex items-center justify-between gap-gutter-sm">
                <h2 class="text-xl font-semibold text-on-surface">{{ __('messages.subject.chapter_directory') }}</h2>
                <span class="text-xs font-medium text-on-surface-variant tabular-nums">
                    {{ trans_choice('messages.subject.showing_chapters', $chapters->count(), ['count' => $chapters->count()]) }}
                </span>
            </div>

            @if ($chapters->isNotEmpty())
                <div class="flex flex-col gap-gutter-md" id="chapter-list">
                    @foreach ($chapters as $chapter)
                        <x-subject.chapter-card
                            :index="$loop->iteration"
                            :subject="$subject"
                            :chapter="$chapter"
                        />
                    @endforeach
                </div>
            @else
                <x-ui.empty-state />
            @endif
        </section>
    </div>

    <x-slot:rightSidebar>
        @if ($relatedQuizzes->isNotEmpty())
            <div>
                <h2 class="text-xs font-semibold uppercase tracking-wider text-on-surface-variant mb-gutter-sm">
                    {{ __('messages.subject.related_tests') }}
                </h2>
                <div class="flex flex-col gap-gutter-sm">
                    @foreach ($relatedQuizzes as $quiz)
                        <a href="{{ route('quizzes.show', $quiz->slug) }}" class="block p-gutter-md rounded-sm bg-surface border border-outline-variant hover:border-primary">
                            <p class="text-[13px] font-medium text-primary">{{ $quiz->title }}</p>
                            <p class="text-xs text-on-surface-variant mt-0.5">
                                {{ __('messages.questions_count', ['count' => $quiz->questions_count]) }} &bull; {{ __('messages.subject.minutes_short', ['minutes' => $quiz->duration_minutes]) }}
                            </p>
                        </a>
                    @endforeach
                </div>
            </div>
        @endif

        <x-ad-slot label="Study Resource" dimensions="300×250 Display Placeholder" />
    </x-slot:rightSidebar>
</x-app-layout>
