@props([
    'paginator',
    'showPerPage' => true,
    'apiMode' => false,
    'options' => null,
    'id' => null,
])

@php
    $total = $paginator->total();
    $currentPage = $paginator->currentPage();
    $lastPage = $paginator->lastPage();
    $perPage = $paginator->perPage();
    $perPageOptions = $options ?? \App\Support\PaginationHelper::pageOptions();
    $selectId = $id ?? ('per-page-' . $paginator->getPageName() . '-' . \Illuminate\Support\Str::random(6));

    if (! in_array($perPage, $perPageOptions, true)) {
        $perPageOptions[] = $perPage;
        sort($perPageOptions);
    }

    $pages = [];
    if ($lastPage <= 7) {
        $pages = range(1, $lastPage);
    } else {
        $pages = [1];
        if ($currentPage > 3) {
            $pages[] = '...';
        }
        for ($i = max(2, $currentPage - 1); $i <= min($lastPage - 1, $currentPage + 1); $i++) {
            $pages[] = $i;
        }
        if ($currentPage < $lastPage - 2) {
            $pages[] = '...';
        }
        $pages[] = $lastPage;
    }

    $queryParams = request()->except(['page', 'per_page']);
    $metaJson = $apiMode ? json_encode(\App\Support\PaginationHelper::meta($paginator)) : null;
    $labelsJson = $apiMode ? json_encode([
        'label' => __('messages.pagination.label'),
        'showing' => __('messages.pagination.showing'),
        'to' => __('messages.pagination.to'),
        'of' => __('messages.pagination.of'),
        'results' => __('messages.pagination.results'),
        'prev' => __('messages.pagination.prev'),
        'next' => __('messages.pagination.next'),
    ]) : null;
@endphp

@if ($total > 0)
    <div
        {{ $attributes->merge(['class' => 'flex flex-col sm:flex-row sm:items-center sm:justify-between gap-gutter-md pt-gutter-md border-t border-outline-variant']) }}
        @if ($apiMode)
            data-api-pagination
            data-pagination-meta="{{ $metaJson }}"
            data-pagination-labels="{{ $labelsJson }}"
        @endif
    >
        {{-- Results Summary & Per-Page Selector --}}
        <div class="flex flex-wrap items-center gap-gutter-md text-xs sm:text-sm text-on-surface-variant">
            <p class="tabular-nums">
                {{ __('messages.pagination.showing') }}
                <span class="font-semibold text-on-surface">{{ $paginator->firstItem() }}</span>
                {{ __('messages.pagination.to') }}
                <span class="font-semibold text-on-surface">{{ $paginator->lastItem() }}</span>
                {{ __('messages.pagination.of') }}
                <span class="font-semibold text-on-surface">{{ $total }}</span>
                {{ __('messages.pagination.results') }}
            </p>

            @if ($showPerPage)
                <form method="GET" action="{{ request()->url() }}" class="inline-flex items-center gap-gutter-xs" data-per-page-form>
                    @foreach ($queryParams as $paramKey => $paramValue)
                        @if (is_array($paramValue))
                            @foreach ($paramValue as $subValue)
                                <input type="hidden" name="{{ $paramKey }}[]" value="{{ $subValue }}">
                            @endforeach
                        @else
                            <input type="hidden" name="{{ $paramKey }}" value="{{ $paramValue }}">
                        @endif
                    @endforeach

                    <label for="{{ $selectId }}" class="text-xs text-on-surface-variant">{{ __('messages.pagination.per_page') }}</label>
                    <select
                        id="{{ $selectId }}"
                        name="per_page"
                        data-per-page-select
                        class="min-h-[36px] rounded-sm border border-outline-variant bg-surface px-gutter-sm py-gutter-xs text-xs font-medium text-on-surface focus:border-primary focus:outline-none tabular-nums"
                    >
                        @foreach ($perPageOptions as $opt)
                            <option value="{{ $opt }}" @selected($perPage === $opt)>{{ $opt }}</option>
                        @endforeach
                    </select>
                </form>
            @endif
        </div>

        {{-- Page Controls --}}
        @if ($lastPage > 1)
            <nav aria-label="{{ __('messages.pagination.label') }}" class="flex items-center flex-wrap gap-gutter-xs">
                @if ($paginator->onFirstPage())
                    <span class="inline-flex items-center justify-center min-h-[38px] px-gutter-sm rounded-sm border border-outline-variant bg-surface-low text-xs font-medium text-on-surface-variant opacity-60">
                        <span class="material-symbols-outlined text-[16px]" aria-hidden="true">chevron_left</span>
                        <span class="hidden sm:inline ml-1">{{ __('messages.pagination.prev') }}</span>
                    </span>
                @else
                    <a
                        href="{{ $paginator->previousPageUrl() }}"
                        rel="prev"
                        class="inline-flex items-center justify-center min-h-[38px] px-gutter-sm rounded-sm border border-outline-variant bg-surface text-xs font-medium text-on-surface hover:border-primary hover:text-primary"
                    >
                        <span class="material-symbols-outlined text-[16px]" aria-hidden="true">chevron_left</span>
                        <span class="hidden sm:inline ml-1">{{ __('messages.pagination.prev') }}</span>
                    </a>
                @endif

                @foreach ($pages as $page)
                    @if ($page === '...')
                        <span class="inline-flex items-center justify-center min-h-[38px] px-gutter-xs text-xs text-on-surface-variant">
                            &hellip;
                        </span>
                    @elseif ($page === $currentPage)
                        <span
                            aria-current="page"
                            class="inline-flex items-center justify-center min-h-[38px] min-w-[38px] px-gutter-sm rounded-sm bg-primary text-on-primary text-xs font-semibold tabular-nums"
                        >
                            {{ $page }}
                        </span>
                    @else
                        <a
                            href="{{ $paginator->url($page) }}"
                            class="inline-flex items-center justify-center min-h-[38px] min-w-[38px] px-gutter-sm rounded-sm border border-outline-variant bg-surface text-xs font-medium text-on-surface hover:border-primary hover:text-primary tabular-nums"
                        >
                            {{ $page }}
                        </a>
                    @endif
                @endforeach

                @if ($paginator->hasMorePages())
                    <a
                        href="{{ $paginator->nextPageUrl() }}"
                        rel="next"
                        class="inline-flex items-center justify-center min-h-[38px] px-gutter-sm rounded-sm border border-outline-variant bg-surface text-xs font-medium text-on-surface hover:border-primary hover:text-primary"
                    >
                        <span class="hidden sm:inline mr-1">{{ __('messages.pagination.next') }}</span>
                        <span class="material-symbols-outlined text-[16px]" aria-hidden="true">chevron_right</span>
                    </a>
                @else
                    <span class="inline-flex items-center justify-center min-h-[38px] px-gutter-sm rounded-sm border border-outline-variant bg-surface-low text-xs font-medium text-on-surface-variant opacity-60">
                        <span class="hidden sm:inline mr-1">{{ __('messages.pagination.next') }}</span>
                        <span class="material-symbols-outlined text-[16px]" aria-hidden="true">chevron_right</span>
                    </span>
                @endif
            </nav>
        @endif
    </div>
@endif
