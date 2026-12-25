@props(['quiz'])

<a
    href="{{ route('quizzes.show', $quiz->slug) }}"
    class="h-full bg-surface border border-outline-variant rounded-sm p-gutter-lg flex flex-col justify-between gap-gutter-sm hover:border-primary"
>
    <div>
        <div class="text-xs font-medium text-primary mb-1">
            {{ $quiz->subject?->name ?? __('nav.quizzes') }}
        </div>
        <h2 class="text-[16px] leading-[24px] font-semibold text-on-surface">
            {{ $quiz->title }}
        </h2>
        @if ($quiz->description)
            <p class="mt-1 text-sm text-on-surface-variant line-clamp-2">{{ $quiz->description }}</p>
        @endif
    </div>

    <div class="flex items-center gap-gutter-md text-xs text-on-surface-variant tabular-nums pt-gutter-xs">
        <span>{{ __('messages.questions_count', ['count' => $quiz->questions_count ?? $quiz->questions->count()]) }}</span>
        <span>{{ __('messages.duration_minutes', ['minutes' => $quiz->duration_minutes]) }}</span>
    </div>
</a>
