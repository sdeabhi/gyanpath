@props(['categories' => collect(), 'showSidebarToggle' => true])

<header class="sticky top-0 z-30 bg-surface border-b border-outline-variant">
    <div class="max-w-[1440px] mx-auto px-gutter-md h-14 flex items-center justify-between gap-gutter-md">
        <div class="flex items-center gap-gutter-md">
            @if ($showSidebarToggle)
                <button
                    type="button"
                    id="sidebar-toggle"
                    aria-label="{{ __('nav.menu') }}"
                    class="lg:hidden inline-flex items-center justify-center min-h-[44px] min-w-[44px] rounded-sm text-on-surface-variant hover:bg-surface-container hover:text-on-surface cursor-pointer"
                >
                    <span class="material-symbols-outlined text-[20px]" aria-hidden="true">menu</span>
                </button>
            @endif

            <a href="{{ route('home') }}" class="flex items-center gap-gutter-xs shrink-0">
                <span class="inline-flex items-center justify-center w-8 h-8 rounded-sm bg-primary text-on-primary">
                    <span class="material-symbols-outlined text-[18px]" aria-hidden="true">menu_book</span>
                </span>
                <span class="text-xl font-semibold text-on-surface tracking-tight">{{ config('app.name', 'GyanPath') }}</span>
            </a>

            <nav aria-label="Primary Navigation" class="hidden lg:flex items-center gap-gutter-xs">
                <a href="{{ route('subjects.index') }}" class="inline-flex items-center gap-gutter-xs px-gutter-sm py-gutter-xs text-[13px] font-medium text-on-surface hover:bg-surface-container rounded-sm">
                    <span>{{ __('nav.subjects') }}</span>
                    <span class="material-symbols-outlined text-[16px]" aria-hidden="true">arrow_drop_down</span>
                </a>
                <a href="{{ route('home') }}#exams" class="inline-flex items-center gap-gutter-xs px-gutter-sm py-gutter-xs text-[13px] font-medium text-on-surface hover:bg-surface-container rounded-sm">
                    <span>{{ __('nav.exam_prep') }}</span>
                    <span class="material-symbols-outlined text-[16px]" aria-hidden="true">arrow_drop_down</span>
                </a>
                <a href="{{ route('home') }}#daily-practice" class="inline-flex items-center gap-gutter-xs px-gutter-sm py-gutter-xs text-[13px] font-medium text-on-surface hover:bg-surface-container rounded-sm">
                    <span>{{ __('nav.practice') }}</span>
                    <span class="material-symbols-outlined text-[16px]" aria-hidden="true">arrow_drop_down</span>
                </a>
                <a href="{{ route('quizzes.index') }}" class="inline-flex items-center gap-gutter-xs px-gutter-sm py-gutter-xs text-[13px] font-medium text-on-surface hover:bg-surface-container rounded-sm">
                    <span>{{ __('nav.quizzes') }}</span>
                    <span class="material-symbols-outlined text-[16px]" aria-hidden="true">arrow_drop_down</span>
                </a>
            </nav>

            <div class="hidden md:block w-52">
                <x-search-box variant="header" />
            </div>

            <button
                id="theme-toggle"
                type="button"
                aria-label="Toggle dark mode"
                class="inline-flex items-center justify-center w-[40px] h-[40px] rounded-full text-on-surface hover:bg-surface-container cursor-pointer"
            >
                <span class="material-symbols-outlined text-[20px]" aria-hidden="true">contrast</span>
            </button>
        </div>

        <div class="flex items-center gap-gutter-sm">
            <x-language-switcher />

            <a href="{{ route('quizzes.index') }}" class="hidden xl:inline-flex items-center px-gutter-sm py-gutter-xs text-[13px] font-medium text-on-surface hover:bg-surface-container rounded-sm">
                {{ __('nav.daily_mcq') }}
            </a>

            <x-ui.button :href="route('admin.login')" variant="compact" class="shrink-0">
                {{ __('nav.sign_in') }}
            </x-ui.button>
        </div>
    </div>

    {{-- Dark Subject Subheader Bar --}}
    @if ($categories->isNotEmpty())
        <nav aria-label="Subject Quick Bar" class="bg-brand-navy text-white dark:bg-surface-high">
            <div class="max-w-[1440px] mx-auto flex items-center h-10 px-gutter-xs">
                <div class="flex-1 flex items-center overflow-x-auto no-scrollbar">
                    <a
                        href="{{ route('subjects.index') }}"
                        class="px-gutter-md h-10 inline-flex items-center text-xs font-medium tracking-wide whitespace-nowrap shrink-0 {{ request()->routeIs('home') || request()->routeIs('subjects.index') || request()->routeIs('categories.*') ? 'bg-primary text-on-primary' : 'text-white hover:bg-brand-navy-hover' }}"
                    >
                        {{ strtoupper(__('nav.all_subjects')) }}
                    </a>
                    @foreach ($categories->flatMap->subjects->take(15) as $navSubject)
                        <a
                            href="{{ route('subjects.show', $navSubject->slug) }}"
                            class="px-gutter-md h-10 inline-flex items-center text-xs font-medium tracking-wide whitespace-nowrap shrink-0 {{ request()->is('subjects/' . $navSubject->slug . '*') ? 'bg-primary text-on-primary' : 'text-white/90 hover:bg-brand-navy-hover' }}"
                        >
                            {{ strtoupper($navSubject->name) }}
                        </a>
                    @endforeach
                </div>
            </div>
        </nav>
    @endif
</header>
