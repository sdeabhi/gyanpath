<x-app-layout :seo="$seo" :categories="$categories" :active-subject="$subject" :active-chapter="$chapter">
    <x-slot:breadcrumbs>
        <x-breadcrumbs :items="[
            ['label' => $subject->name, 'url' => route('subjects.show', $subject->slug)],
            ['label' => $chapter->title],
        ]" />
    </x-slot:breadcrumbs>

    <header class="mb-gutter-lg pb-gutter-md border-b border-outline-variant">
        <h1 class="text-2xl sm:text-[32px] sm:leading-[40px] font-bold text-on-surface">{{ $chapter->title }}</h1>
        @if ($chapter->description)
            <p class="mt-gutter-xs text-[15px] leading-[24px] text-on-surface-variant">{{ $chapter->description }}</p>
        @endif
    </header>

    @if ($topics->isNotEmpty())
        <div class="space-y-6">
            @foreach ($topics as $topic)
                <section class="rounded-sm border border-outline-variant bg-surface p-gutter-lg">
                    <h2 class="text-lg font-semibold text-on-surface mb-gutter-sm">{{ $topic->title }}</h2>
                    @if ($topic->lessons->isNotEmpty())
                        <ul class="divide-y divide-outline-variant">
                            @foreach ($topic->lessons as $lesson)
                                <li class="py-gutter-sm flex items-center justify-between gap-gutter-md">
                                    <a href="{{ route('lessons.show', $lesson->slug) }}" class="font-medium text-primary hover:underline">
                                        {{ $lesson->title }}
                                    </a>
                                    <span class="text-xs text-on-surface-variant tabular-nums">
                                        {{ __('messages.reading_time', ['minutes' => $lesson->reading_time_minutes]) }}
                                    </span>
                                </li>
                            @endforeach
                        </ul>
                    @else
                        <x-ui.empty-state />
                    @endif
                </section>
            @endforeach
        </div>
    @else
        <x-ui.empty-state />
    @endif
</x-app-layout>
