<x-app-layout
    :seo="$seo"
    :categories="$categories"
    :active-subject="$subject"
    :active-lesson="$lesson"
    :active-chapter="$chapter"
>
    <x-slot:breadcrumbs>
        <x-breadcrumbs :items="array_values(array_filter([
            $subject ? ['label' => $subject->name, 'url' => route('subjects.show', $subject->slug)] : null,
            $subject && $chapter ? ['label' => $chapter->title, 'url' => route('chapters.show', [$subject->slug, $chapter->slug])] : null,
            ['label' => $lesson->title],
        ]))" />
    </x-slot:breadcrumbs>

    <article class="flex flex-col gap-gutter-lg">
        {{-- Lesson Header & Actions --}}
        <header class="flex flex-col gap-gutter-md border-b border-outline-variant pb-gutter-lg">
            <div>
                <h1 class="text-2xl sm:text-[32px] sm:leading-[40px] font-bold tracking-tight text-on-surface text-balance">
                    {{ $lesson->title }}
                </h1>
                <p class="text-[15px] leading-[24px] text-on-surface-variant mt-gutter-xs">
                    {{ $lesson->content_type->label() }} &bull; {{ __('messages.reading_time', ['minutes' => $lesson->reading_time_minutes]) }}
                </p>
            </div>

            <div class="flex flex-wrap items-center justify-between gap-gutter-sm">
                <p class="text-xs font-medium text-on-surface-variant">
                    {{ $subject?->name }}@if ($chapter) &bull; {{ $chapter->title }}@endif
                </p>

                <button
                    type="button"
                    data-share-btn
                    data-share-title="{{ $lesson->title }}"
                    data-copied-label="{{ __('messages.lesson.link_copied') }}"
                    aria-label="{{ __('messages.lesson.share') }}"
                    class="inline-flex items-center gap-gutter-xs min-h-[44px] px-gutter-md rounded-sm border border-outline-variant text-sm font-medium text-on-surface hover:border-primary hover:text-primary cursor-pointer"
                >
                    <span class="material-symbols-outlined text-[18px]" aria-hidden="true">share</span>
                    <span data-share-label>{{ __('messages.lesson.share') }}</span>
                </button>
            </div>
        </header>

        {{-- Summary --}}
        @if ($lesson->summary)
            <p class="text-[17px] leading-[28px] text-on-surface text-pretty">
                {{ $lesson->summary }}
            </p>
        @endif

        {{-- Main Lesson Content --}}
        <div class="text-[15px] leading-[24px] text-on-surface space-y-4">
            {!! nl2br(e($lesson->content ?? '')) !!}
        </div>

        {{-- Non-intrusive Content Banner Placeholder --}}
        <x-ad-slot label="Study Notice" dimensions="Responsive In-Article Placeholder" />

        {{-- Inline Quick Practice MCQ (when available for topic) --}}
        @if ($quickQuestion && $quickQuestion->options->isNotEmpty())
            <x-lesson.quick-mcq :question="$quickQuestion" />
        @endif

        {{-- Tags --}}
        @if ($lesson->tags->isNotEmpty())
            <div class="pt-gutter-md border-t border-outline-variant flex flex-wrap gap-gutter-sm">
                @foreach ($lesson->tags as $tag)
                    <span class="px-gutter-md py-gutter-xs rounded-full bg-surface-container text-xs font-medium text-on-secondary-container">
                        #{{ $tag->name }}
                    </span>
                @endforeach
            </div>
        @endif

        {{-- Previous / Next Navigation --}}
        <x-lesson.pagination :previous="$previousLesson" :next="$nextLesson" />
    </article>

    <x-slot:rightSidebar>
        @if ($relatedLessons->isNotEmpty())
            <div>
                <h2 class="text-[13px] font-medium text-on-surface mb-gutter-sm">{{ __('nav.related_lessons') }}</h2>
                <ul class="flex flex-col gap-gutter-xs text-sm text-on-surface-variant border-l border-outline-variant pl-gutter-sm">
                    @foreach ($relatedLessons as $related)
                        <li>
                            <a href="{{ route('lessons.show', $related->slug) }}" class="hover:text-primary">
                                {{ $related->title }}
                            </a>
                        </li>
                    @endforeach
                </ul>
            </div>
        @endif

        @if ($relatedQuiz)
            <div>
                <h2 class="text-[13px] font-medium text-on-surface mb-gutter-xs">{{ __('messages.lesson.relevant_quiz') }}</h2>
                <a href="{{ route('quizzes.show', $relatedQuiz->slug) }}" class="block p-gutter-md rounded-sm bg-surface border border-outline-variant hover:border-primary">
                    <p class="text-[13px] font-medium text-primary">{{ $relatedQuiz->title }}</p>
                    <p class="text-sm text-on-surface-variant">
                        {{ __('messages.questions_count', ['count' => $relatedQuiz->questions_count]) }} &bull; {{ __('messages.lesson.bilingual') }}
                    </p>
                </a>
            </div>
        @endif

        <x-ad-slot label="Study Resource" dimensions="Display Unit Placeholder" />
    </x-slot:rightSidebar>
</x-app-layout>
