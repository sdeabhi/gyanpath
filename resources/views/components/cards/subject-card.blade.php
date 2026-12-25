@props(['subject'])

@php
    $iconMap = [
        'reasoning' => 'psychology',
        'uttar-pradesh-gk' => 'account_balance',
        'bihar-gk' => 'temple_buddhist',
        'mathematics' => 'calculate',
        'english' => 'spellcheck',
        'hindi' => 'translate',
        'general-knowledge' => 'public',
        'full-forms' => 'abc',
        'computer-knowledge' => 'computer',
        'current-affairs' => 'newspaper',
        'general-science' => 'science',
        'history' => 'history_edu',
        'geography' => 'explore',
        'indian-constitution' => 'gavel',
        'economics' => 'trending_up',
    ];
    $icon = $iconMap[$subject->slug] ?? 'menu_book';
    $chaptersCount = $subject->chapters_count ?? 0;
@endphp

<a
    href="{{ route('subjects.show', $subject->slug) }}"
    class="h-full bg-surface border border-outline-variant rounded-sm p-gutter-lg flex flex-col justify-between gap-gutter-md hover:border-primary"
>
    <div class="flex flex-col gap-gutter-sm">
        <div class="flex items-center justify-between gap-gutter-sm">
            <span class="material-symbols-outlined text-primary text-[24px]" aria-hidden="true">{{ $icon }}</span>
            <span class="text-xs font-medium text-on-secondary-container bg-surface-container px-gutter-sm py-gutter-xs rounded-full tabular-nums">
                {{ $chaptersCount > 0 ? "{$chaptersCount} Chapters" : ($subject->category?->name ?? __('nav.subjects')) }}
            </span>
        </div>

        <h3 class="text-[16px] leading-[24px] font-semibold text-on-surface">
            {{ $subject->name }}
        </h3>

        @if ($subject->description)
            <p class="text-sm text-on-surface-variant line-clamp-2">
                {{ $subject->description }}
            </p>
        @endif
    </div>

    <span class="text-[13px] font-medium text-primary">
        Explore {{ $subject->name }} &rarr;
    </span>
</a>
