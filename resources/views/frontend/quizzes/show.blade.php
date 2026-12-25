<x-app-layout :seo="$seo" :categories="$categories" :active-subject="$quiz->subject">
    <x-slot:breadcrumbs>
        <x-breadcrumbs :items="[
            ['label' => __('nav.quizzes'), 'url' => route('quizzes.index')],
            ['label' => $quiz->title],
        ]" />
    </x-slot:breadcrumbs>

    <header class="mb-gutter-lg pb-gutter-md border-b border-outline-variant">
        <h1 class="text-2xl sm:text-[32px] sm:leading-[40px] font-bold text-on-surface">{{ $quiz->title }}</h1>
        @if ($quiz->description)
            <p class="mt-gutter-xs text-[15px] leading-[24px] text-on-surface-variant">{{ $quiz->description }}</p>
        @endif
        <div class="mt-gutter-sm flex flex-wrap gap-gutter-md text-xs text-on-surface-variant tabular-nums">
            <span>{{ __('messages.questions_count', ['count' => $quiz->questions->count()]) }}</span>
            <span>{{ __('messages.duration_minutes', ['minutes' => $quiz->duration_minutes]) }}</span>
        </div>
    </header>

    @if ($quiz->questions->isNotEmpty())
        <div class="space-y-6">
            @foreach ($quiz->questions as $question)
                <x-lesson.quick-mcq :question="$question" />
            @endforeach
        </div>
    @else
        <x-ui.empty-state />
    @endif
</x-app-layout>
