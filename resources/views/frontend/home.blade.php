<x-app-layout :seo="$seo" :categories="$categories" :show-sidebar="false">
    {{-- Hero Section --}}
    <x-home.hero :popular-tags="$popularTags" />

    {{-- Popular Subjects --}}
    <section id="subjects" class="max-w-[1440px] mx-auto px-gutter-lg py-section">
        <x-ui.section-header
            :title="__('messages.home.popular_subjects')"
            :subtitle="__('messages.home.popular_subjects_subtitle')"
            :action-label="__('messages.home.view_all_subjects', ['count' => $totalSubjects])"
            :action-href="route('subjects.index')"
        />

        @if ($featuredSubjects->isNotEmpty())
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-gutter-md items-stretch">
                @foreach ($featuredSubjects as $subject)
                    <x-cards.subject-card :subject="$subject" />
                @endforeach
            </div>
        @else
            <p class="text-sm text-on-surface-variant">{{ __('messages.no_content_yet') }}</p>
        @endif
    </section>

    {{-- Resource Placeholder Slot --}}
    <x-ad-slot label="Study Notice" dimensions="728×90 Featured Banner Placeholder" />

    {{-- Explore by Exam --}}
    <section id="exams" class="bg-surface border-y border-outline-variant py-section">
        <div class="max-w-[1440px] mx-auto px-gutter-lg">
            <x-ui.section-header
                :title="__('messages.home.explore_by_exam')"
                :subtitle="__('messages.home.explore_by_exam_subtitle')"
            />

            <div class="grid grid-cols-2 sm:grid-cols-4 lg:grid-cols-7 gap-gutter-md">
                @foreach ($exams as $exam)
                    <x-cards.exam-card
                        :title="$exam['title']"
                        :subtitle="$exam['subtitle']"
                        :href="route('categories.index')"
                    />
                @endforeach
            </div>
        </div>
    </section>

    {{-- Popular Learning Resources & Daily Practice --}}
    <section id="daily-practice" class="max-w-[1440px] mx-auto px-gutter-lg py-section grid grid-cols-1 lg:grid-cols-12 gap-gutter-xl">
        <div class="lg:col-span-5 flex flex-col gap-gutter-md">
            <h2 class="text-2xl font-semibold tracking-tight text-on-surface">{{ __('messages.home.popular_resources') }}</h2>

            <div class="bg-surface border border-outline-variant rounded-sm divide-y divide-outline-variant">
                @forelse ($recentLessons as $lesson)
                    <a href="{{ route('lessons.show', $lesson->slug) }}" class="p-gutter-md flex items-center justify-between gap-gutter-sm hover:bg-surface-low">
                        <div>
                            <p class="text-[16px] leading-[24px] font-semibold text-on-surface">{{ $lesson->title }}</p>
                            <p class="text-xs font-medium text-on-surface-variant">
                                {{ $lesson->topic?->chapter?->subject?->name }} &bull; {{ __('messages.reading_time', ['minutes' => $lesson->reading_time_minutes]) }}
                            </p>
                        </div>
                        <span class="material-symbols-outlined text-on-surface-variant text-[20px]" aria-hidden="true">chevron_right</span>
                    </a>
                @empty
                    <div class="p-gutter-md text-sm text-on-surface-variant">
                        {{ __('messages.no_content_yet') }}
                    </div>
                @endforelse
            </div>
        </div>

        <div class="lg:col-span-7 flex flex-col gap-gutter-md">
            <h2 class="text-2xl font-semibold tracking-tight text-on-surface">{{ __('messages.home.daily_practice') }}</h2>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-gutter-md items-stretch">
                @foreach ($practiceCards as $card)
                    <x-cards.practice-card
                        :badge="$card['badge']"
                        :title="$card['title']"
                        :description="$card['description']"
                        :cta-label="$card['ctaLabel']"
                        :cta-href="$card['ctaHref']"
                        :primary="$card['primary']"
                    />
                @endforeach
            </div>
        </div>
    </section>

    {{-- Why Learn With Us --}}
    <section class="bg-surface border-t border-outline-variant py-section">
        <div class="max-w-[1440px] mx-auto px-gutter-lg">
            <h2 class="text-2xl font-semibold tracking-tight text-on-surface mb-gutter-lg">{{ __('messages.home.why_learn') }}</h2>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-gutter-md">
                @foreach ($features as $feature)
                    <x-cards.feature-card
                        :icon="$feature['icon']"
                        :title="$feature['title']"
                        :description="$feature['description']"
                    />
                @endforeach
            </div>
        </div>
    </section>
</x-app-layout>
