@props([
    'seo' => null,
    'categories' => collect(),
    'activeSubject' => null,
    'activeLesson' => null,
    'activeChapter' => null,
    'showSidebar' => true,
])
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <x-seo-meta :seo="$seo" />

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Noto+Sans+Devanagari:wght@400;500;600;700&family=Spline+Sans+Mono:wght@500&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=block" rel="stylesheet">

    <script nonce="{{ $cspNonce ?? '' }}">
        if (localStorage.getItem('gyanpath_theme') === 'dark') {
            document.documentElement.classList.add('dark');
        }
    </script>

    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @endif
</head>
<body class="min-h-screen flex flex-col bg-background text-on-background antialiased">
    @php
        $announcementEnabled = \App\Models\SiteSetting::getBool('announcement_enabled', false);
        $announcementText = $announcementEnabled ? \App\Models\SiteSetting::getValue('announcement_text') : null;
        $announcementUrl = $announcementEnabled ? \App\Models\SiteSetting::getValue('announcement_url') : null;
    @endphp

    @if ($announcementEnabled && $announcementText)
        <div class="bg-primary text-on-primary text-xs sm:text-sm py-gutter-xs px-gutter-md text-center font-medium">
            @if ($announcementUrl)
                <a href="{{ $announcementUrl }}" class="hover:underline">{{ $announcementText }}</a>
            @else
                <span>{{ $announcementText }}</span>
            @endif
        </div>
    @endif

    <x-header :categories="$categories" :show-sidebar-toggle="$showSidebar" />

    @if ($showSidebar)
        {{-- Mobile Collapsible Chapter Bar --}}
        <div class="lg:hidden px-gutter-md py-gutter-xs bg-surface-low border-b border-outline-variant flex items-center justify-between gap-gutter-sm">
            <span class="text-xs font-medium text-on-surface truncate">
                {{ $activeSubject?->name ?? __('nav.all_subjects') }}
                @if ($activeLesson)
                    &bull; {{ $activeLesson->title }}
                @elseif ($activeChapter)
                    &bull; {{ $activeChapter->title }}
                @endif
            </span>
            <button id="chapters-chip-btn" type="button" class="text-xs font-medium text-primary shrink-0 cursor-pointer">
                {{ __('nav.chapters') }} &#9662;
            </button>
        </div>

        <div class="max-w-[1440px] w-full mx-auto flex-1 grid grid-cols-1 lg:grid-cols-[260px_minmax(0,1fr)_240px]">
            <x-sidebar
                :categories="$categories"
                :active-subject="$activeSubject"
                :active-lesson="$activeLesson"
                :active-chapter="$activeChapter"
            />

            <main id="main-content" class="bg-surface px-gutter-md py-gutter-lg sm:px-gutter-xl sm:py-gutter-xl">
                <div class="max-w-prose mx-auto">
                    @isset($breadcrumbs)
                        <x-breadcrumbs :items="$breadcrumbs" />
                    @endisset

                    {{ $slot }}
                </div>
            </main>

            <aside aria-label="{{ __('nav.on_this_page') }}" class="hidden lg:block bg-background border-l border-outline-variant p-gutter-md sticky top-24 max-h-[calc(100vh-6rem)] overflow-y-auto">
                <div class="flex flex-col gap-gutter-lg">
                    @isset($rightSidebar)
                        {{ $rightSidebar }}
                    @else
                        <div class="bg-surface border border-outline-variant rounded-sm p-gutter-md flex flex-col gap-gutter-xs">
                            <h2 class="text-[13px] font-medium text-on-surface">{{ __('messages.resource_panel') }}</h2>
                            <p class="text-sm text-on-surface-variant">{{ __('messages.study_tip') }}</p>
                        </div>

                        <div class="bg-surface border border-outline-variant rounded-sm p-gutter-md">
                            <h2 class="text-[13px] font-medium text-on-surface mb-gutter-sm">{{ __('nav.quick_links') }}</h2>
                            <ul class="space-y-2 text-sm">
                                <li><a href="{{ route('categories.index') }}" class="text-primary hover:underline">{{ __('nav.categories') }}</a></li>
                                <li><a href="{{ route('quizzes.index') }}" class="text-primary hover:underline">{{ __('nav.quizzes') }}</a></li>
                                <li><a href="{{ route('search') }}" class="text-primary hover:underline">{{ __('nav.search') }}</a></li>
                            </ul>
                        </div>
                    @endisset
                </div>
            </aside>
        </div>
    @else
        <main id="main-content" class="flex-1">
            {{ $slot }}
        </main>
    @endif

    <x-footer :categories="$categories" />
</body>
</html>
