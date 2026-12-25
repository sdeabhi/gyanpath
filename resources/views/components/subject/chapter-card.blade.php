@props(['index', 'subject', 'chapter'])

@php
    $topicsCount = $chapter->topics->count();
    $readingMinutes = $chapter->topics->flatMap->lessons->sum('reading_time_minutes');
    $searchText = strtolower($chapter->title . ' ' . ($chapter->description ?? '') . ' ' . $chapter->topics->pluck('title')->implode(' '));
@endphp

<article
    data-chapter-card
    data-search="{{ $searchText }}"
    class="rounded-sm border border-outline-variant bg-surface p-gutter-lg flex flex-col gap-gutter-sm hover:border-primary"
>
    <h3 class="text-[16px] leading-[24px] font-semibold text-on-surface">
        <a href="{{ route('chapters.show', [$subject->slug, $chapter->slug]) }}" class="hover:text-primary">
            {{ $index }}. {{ $chapter->title }}
        </a>
    </h3>

    @if ($chapter->description)
        <p class="text-sm text-on-surface-variant">
            {{ $chapter->description }}
        </p>
    @endif

    <div class="flex items-center gap-gutter-sm">
        <span class="inline-flex items-center px-gutter-sm py-gutter-xs rounded-full bg-surface-container text-xs font-medium text-on-surface-variant tabular-nums">
            {{ $topicsCount }} {{ $topicsCount === 1 ? 'Topic' : 'Topics' }}
            @if ($readingMinutes > 0)
                &bull; {{ $readingMinutes }} min
            @endif
        </span>
    </div>

    @if ($chapter->topics->isNotEmpty())
        <div class="flex flex-wrap gap-gutter-xs pt-gutter-xs">
            @foreach ($chapter->topics as $topic)
                @php
                    $firstTopicLesson = $topic->lessons->first();
                    $topicUrl = $firstTopicLesson
                        ? route('lessons.show', $firstTopicLesson->slug)
                        : route('chapters.show', [$subject->slug, $chapter->slug]);
                @endphp
                <a
                    href="{{ $topicUrl }}"
                    class="px-gutter-sm py-gutter-xs rounded-sm border border-outline-variant bg-surface-low text-xs font-medium text-on-surface hover:border-primary hover:text-primary"
                >
                    {{ $topic->title }}
                </a>
            @endforeach
        </div>
    @endif
</article>
