@props(['previous' => null, 'next' => null])

@if ($previous || $next)
    <nav aria-label="Lesson Pagination" class="flex items-center justify-between gap-gutter-md pt-gutter-lg border-t border-outline-variant">
        @if ($previous)
            <x-ui.button :href="route('lessons.show', $previous->slug)" variant="secondary" icon="arrow_back">
                Previous: {{ \Illuminate\Support\Str::limit($previous->title, 28) }}
            </x-ui.button>
        @else
            <span></span>
        @endif

        @if ($next)
            <x-ui.button :href="route('lessons.show', $next->slug)" variant="primary" icon="arrow_forward" icon-position="right">
                Next: {{ \Illuminate\Support\Str::limit($next->title, 28) }}
            </x-ui.button>
        @endif
    </nav>
@endif
