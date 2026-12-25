@props([
    'categories' => collect(),
    'activeSubject' => null,
    'activeLesson' => null,
    'activeChapter' => null,
])

@if ($activeSubject)
    @php
        $subjectQuizzes = $activeSubject->relationLoaded('quizzes')
            ? $activeSubject->quizzes
            : $activeSubject->quizzes()->published()->ordered()->get();
        $isSubjectHome = request()->routeIs('subjects.show');
    @endphp

    <div class="flex flex-col gap-gutter-lg">
        {{-- Subject Overview Group --}}
        <div class="flex flex-col gap-gutter-xs">
            <h2 class="px-gutter-md text-xs font-medium uppercase tracking-wider text-on-surface-variant">
                {{ strtoupper($activeSubject->name) }} OVERVIEW
            </h2>
            <div class="flex flex-col ml-gutter-md border-l border-outline-variant">
                <a
                    href="{{ route('subjects.show', $activeSubject->slug) }}"
                    @if ($isSubjectHome) aria-current="page" @endif
                    class="min-h-[34px] flex items-center px-gutter-md py-gutter-xs text-sm {{ $isSubjectHome ? '-ml-[2px] border-l-2 border-primary bg-surface-high font-semibold text-on-surface' : 'text-on-surface hover:bg-surface-high' }}"
                >
                    {{ $activeSubject->name }} Home
                </a>
            </div>
        </div>

        {{-- Chapters & Topics/Lessons Groups --}}
        @foreach ($activeSubject->chapters as $chapter)
            <div class="flex flex-col gap-gutter-xs">
                <h2 class="px-gutter-md text-xs font-medium uppercase tracking-wider text-on-surface-variant">
                    <a href="{{ route('chapters.show', [$activeSubject->slug, $chapter->slug]) }}" class="hover:text-primary">
                        {{ strtoupper($chapter->title) }}
                    </a>
                </h2>

                <div class="flex flex-col ml-gutter-md border-l border-outline-variant">
                    @forelse ($chapter->topics as $topic)
                        @if ($topic->lessons->isNotEmpty())
                            @foreach ($topic->lessons as $navLesson)
                                @php
                                    $isCurrent = $activeLesson && $activeLesson->id === $navLesson->id;
                                @endphp
                                <a
                                    href="{{ route('lessons.show', $navLesson->slug) }}"
                                    @if ($isCurrent) aria-current="page" @endif
                                    class="min-h-[34px] flex items-center px-gutter-md py-gutter-xs text-sm {{ $isCurrent ? '-ml-[2px] border-l-2 border-primary bg-surface-high font-semibold text-on-surface' : 'text-on-surface hover:bg-surface-high' }}"
                                >
                                    {{ $navLesson->title }}
                                </a>
                            @endforeach
                        @else
                            <a
                                href="{{ route('chapters.show', [$activeSubject->slug, $chapter->slug]) }}"
                                class="min-h-[34px] flex items-center px-gutter-md py-gutter-xs text-sm text-on-surface hover:bg-surface-high"
                            >
                                {{ $topic->title }}
                            </a>
                        @endif
                    @empty
                        <a
                            href="{{ route('chapters.show', [$activeSubject->slug, $chapter->slug]) }}"
                            @if ($activeChapter && $activeChapter->id === $chapter->id) aria-current="page" @endif
                            class="min-h-[34px] flex items-center px-gutter-md py-gutter-xs text-sm {{ ($activeChapter && $activeChapter->id === $chapter->id) ? '-ml-[2px] border-l-2 border-primary bg-surface-high font-semibold text-on-surface' : 'text-on-surface hover:bg-surface-high' }}"
                        >
                            {{ $chapter->title }}
                        </a>
                    @endforelse
                </div>
            </div>
        @endforeach

        {{-- Practice & Quizzes Group --}}
        @if ($subjectQuizzes->isNotEmpty())
            <div class="flex flex-col gap-gutter-xs">
                <h2 class="px-gutter-md text-xs font-medium uppercase tracking-wider text-on-surface-variant">
                    PRACTICE &amp; QUIZZES
                </h2>
                <div class="flex flex-col ml-gutter-md border-l border-outline-variant">
                    @foreach ($subjectQuizzes as $quiz)
                        @php
                            $isCurrentQuiz = request()->is('quizzes/' . $quiz->slug);
                        @endphp
                        <a
                            href="{{ route('quizzes.show', $quiz->slug) }}"
                            @if ($isCurrentQuiz) aria-current="page" @endif
                            class="min-h-[34px] flex items-center px-gutter-md py-gutter-xs text-sm {{ $isCurrentQuiz ? '-ml-[2px] border-l-2 border-primary bg-surface-high font-semibold text-on-surface' : 'text-on-surface hover:bg-surface-high' }}"
                        >
                            {{ $quiz->title }}
                        </a>
                    @endforeach
                </div>
            </div>
        @endif
    </div>
@else
    <div class="flex flex-col gap-gutter-lg">
        @forelse ($categories as $category)
            <div class="flex flex-col gap-gutter-xs">
                <h2 class="px-gutter-md text-xs font-medium uppercase tracking-wider text-on-surface-variant">
                    <a href="{{ route('categories.show', $category->slug) }}" class="hover:text-primary">
                        {{ strtoupper($category->name) }}
                    </a>
                </h2>

                <div class="flex flex-col ml-gutter-md border-l border-outline-variant">
                    @foreach ($category->subjects as $subject)
                        <a
                            href="{{ route('subjects.show', $subject->slug) }}"
                            class="min-h-[34px] flex items-center px-gutter-md py-gutter-xs text-sm text-on-surface hover:bg-surface-high"
                        >
                            {{ $subject->name }}
                        </a>
                    @endforeach
                </div>
            </div>
        @empty
            <p class="text-xs text-on-surface-variant px-gutter-md">{{ __('messages.no_content_yet') }}</p>
        @endforelse
    </div>
@endif
