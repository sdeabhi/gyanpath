@props(['variant' => 'header'])

@if ($variant === 'hero')
    <form action="{{ route('search') }}" method="GET" role="search" class="w-full max-w-2xl">
        <div class="flex items-center bg-background border border-outline-variant rounded-md focus-within:border-primary overflow-hidden">
            <input
                id="hero-search"
                type="search"
                name="q"
                value="{{ request('q') }}"
                aria-label="{{ __('messages.search_placeholder') }}"
                placeholder="{{ __('messages.search_placeholder') }}"
                class="w-full min-h-[52px] px-gutter-lg py-gutter-sm border-0 bg-transparent text-[15px] text-on-surface placeholder:text-on-surface-variant focus:outline-none"
            >
            <button
                type="submit"
                aria-label="{{ __('nav.search') }}"
                class="inline-flex items-center justify-center min-w-[56px] min-h-[52px] px-gutter-lg bg-primary text-on-primary font-semibold text-sm hover:opacity-90 cursor-pointer"
            >
                <span class="material-symbols-outlined text-[22px]" aria-hidden="true">search</span>
            </button>
        </div>
    </form>
@else
    <form action="{{ route('search') }}" method="GET" role="search" class="flex items-center w-full bg-surface dark:bg-background border border-outline-variant rounded-full focus-within:border-primary overflow-hidden">
        <label for="header-search" class="sr-only">{{ __('nav.search') }}</label>
        <input
            id="header-search"
            type="search"
            name="q"
            value="{{ request('q') }}"
            placeholder="{{ __('nav.search') }}..."
            class="w-full min-h-[36px] px-gutter-md py-gutter-xs border-0 bg-transparent text-sm text-on-surface placeholder:text-on-surface-variant focus:outline-none"
        >
        <button
            type="submit"
            aria-label="{{ __('nav.search') }}"
            class="inline-flex items-center justify-center min-w-[36px] min-h-[36px] pr-gutter-xs text-on-surface-variant hover:text-primary cursor-pointer"
        >
            <span class="material-symbols-outlined text-[18px]" aria-hidden="true">search</span>
        </button>
    </form>
@endif
