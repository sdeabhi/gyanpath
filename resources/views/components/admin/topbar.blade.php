<header class="sticky top-0 z-30 bg-surface border-b border-outline-variant h-14">
    <div class="max-w-[1440px] mx-auto px-gutter-md h-full flex items-center justify-between gap-gutter-sm">
        <div class="flex items-center gap-gutter-sm">
            <button
                id="admin-sidebar-toggle"
                type="button"
                aria-label="{{ __('admin.menu') }}"
                class="lg:hidden inline-flex items-center justify-center min-h-[44px] min-w-[44px] rounded-sm text-on-surface-variant hover:bg-surface-container hover:text-on-surface cursor-pointer"
            >
                <span class="material-symbols-outlined text-[20px]" aria-hidden="true">menu</span>
            </button>

            <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-gutter-xs shrink-0">
                <span class="inline-flex items-center justify-center w-8 h-8 rounded-sm bg-primary text-on-primary">
                    <span class="material-symbols-outlined text-[18px]" aria-hidden="true">admin_panel_settings</span>
                </span>
                <span class="text-base sm:text-lg font-semibold text-on-surface tracking-tight">{{ __('admin.panel_title') }}</span>
            </a>
        </div>

        <div class="flex items-center gap-gutter-xs sm:gap-gutter-sm">
            <a
                href="{{ route('home') }}"
                target="_blank"
                rel="noopener"
                class="hidden sm:inline-flex items-center gap-gutter-xs px-gutter-sm py-gutter-xs rounded-sm border border-outline-variant bg-surface-low text-xs font-medium text-on-surface hover:border-primary hover:text-primary"
            >
                <span class="material-symbols-outlined text-[16px]" aria-hidden="true">open_in_new</span>
                <span>{{ __('admin.view_site') }}</span>
            </a>

            <button
                id="theme-toggle"
                type="button"
                aria-label="Toggle dark mode"
                class="inline-flex items-center justify-center w-[40px] h-[40px] rounded-full text-on-surface hover:bg-surface-container cursor-pointer"
            >
                <span class="material-symbols-outlined text-[20px]" aria-hidden="true">contrast</span>
            </button>

            <div class="hidden sm:block">
                <x-language-switcher />
            </div>

            <span class="hidden md:inline-flex items-center px-gutter-sm py-gutter-xs rounded-full bg-surface-container text-xs font-medium text-on-surface-variant">
                {{ auth()->user()?->name }}
            </span>

            <form method="POST" action="{{ route('admin.logout') }}">
                @csrf
                <button
                    type="submit"
                    class="inline-flex items-center gap-gutter-xs min-h-[38px] px-gutter-sm rounded-sm border border-outline-variant bg-surface text-xs font-medium text-on-surface hover:bg-surface-container cursor-pointer"
                >
                    <span class="material-symbols-outlined text-[16px]" aria-hidden="true">logout</span>
                    <span class="hidden sm:inline">{{ __('nav.logout') }}</span>
                </button>
            </form>
        </div>
    </div>
</header>
