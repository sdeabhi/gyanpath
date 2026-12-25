@props([
    'categories' => collect(),
    'activeSubject' => null,
    'activeLesson' => null,
    'activeChapter' => null,
])

{{-- Desktop Sticky 260px Sidebar --}}
<aside
    id="left-sidebar"
    aria-label="{{ __('nav.all_subjects') }}"
    class="hidden lg:block w-[260px] shrink-0 bg-surface-low border-r border-outline-variant py-gutter-md lg:sticky lg:top-24 lg:max-h-[calc(100vh-6rem)] lg:overflow-y-auto"
>
    <nav aria-label="Subject Chapters">
        <x-sidebar-tree
            :categories="$categories"
            :active-subject="$activeSubject"
            :active-lesson="$activeLesson"
            :active-chapter="$activeChapter"
        />
    </nav>
</aside>

{{-- Slide-in Mobile Subject Drawer --}}
<div id="mobile-drawer" hidden class="fixed inset-0 z-40 flex lg:hidden">
    <div class="w-72 bg-surface-low border-r border-outline-variant py-gutter-md flex flex-col gap-gutter-md overflow-y-auto">
        <div class="px-gutter-md flex items-center justify-between">
            <h2 class="text-lg font-semibold text-on-surface">
                {{ $activeSubject?->name ?? __('nav.all_subjects') }}
            </h2>
            <button
                id="close-drawer-btn"
                type="button"
                aria-label="Close chapters"
                class="inline-flex items-center justify-center w-[44px] h-[44px] rounded-sm text-on-surface hover:bg-surface-container cursor-pointer"
            >
                <span class="material-symbols-outlined text-[22px]" aria-hidden="true">close</span>
            </button>
        </div>

        <div class="px-gutter-md">
            <x-search-box variant="header" />
        </div>

        <nav aria-label="Mobile Subject Chapters">
            <x-sidebar-tree
                :categories="$categories"
                :active-subject="$activeSubject"
                :active-lesson="$activeLesson"
                :active-chapter="$activeChapter"
            />
        </nav>
    </div>

    <div id="drawer-backdrop" class="flex-1 bg-brand-navy/40"></div>
</div>
