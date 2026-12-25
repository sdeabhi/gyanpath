{{-- Desktop Sticky 260px Admin Sidebar --}}
<aside
    id="admin-sidebar"
    aria-label="{{ __('admin.menu') }}"
    class="hidden lg:block w-[260px] shrink-0 bg-surface-low border-r border-outline-variant py-gutter-md lg:sticky lg:top-14 lg:max-h-[calc(100vh-3.5rem)] lg:overflow-y-auto"
>
    <nav aria-label="{{ __('admin.menu') }}">
        <x-admin.sidebar-nav />
    </nav>
</aside>

{{-- Slide-in Mobile Admin Drawer --}}
<div id="admin-mobile-drawer" hidden class="fixed inset-0 z-40 flex lg:hidden">
    <div class="w-72 bg-surface-low border-r border-outline-variant py-gutter-md flex flex-col gap-gutter-md overflow-y-auto">
        <div class="px-gutter-md flex items-center justify-between">
            <span class="text-base font-semibold text-on-surface">{{ __('admin.panel_title') }}</span>
            <button
                id="admin-close-drawer-btn"
                type="button"
                aria-label="{{ __('admin.close_menu') }}"
                class="inline-flex items-center justify-center w-[44px] h-[44px] rounded-sm text-on-surface hover:bg-surface-container cursor-pointer"
            >
                <span class="material-symbols-outlined text-[22px]" aria-hidden="true">close</span>
            </button>
        </div>

        <nav aria-label="{{ __('admin.menu') }}">
            <x-admin.sidebar-nav />
        </nav>
    </div>

    <div id="admin-drawer-backdrop" class="flex-1 bg-brand-navy/40"></div>
</div>
