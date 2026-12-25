@props(['title' => null])
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="robots" content="noindex, nofollow">
    <title>{{ $title ? "{$title} | " . __('messages.admin.title') : __('messages.admin.title') }}</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Noto+Sans+Devanagari:wght@400;500;600;700&display=swap" rel="stylesheet">

    <script>
        if (localStorage.getItem('gyanpath_theme') === 'dark') {
            document.documentElement.classList.add('dark');
        }
    </script>

    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @endif
</head>
<body class="min-h-screen bg-background text-on-background flex flex-col antialiased">
    <header class="bg-brand-navy text-white border-b border-slate-800">
        <div class="max-w-[1440px] mx-auto px-4 sm:px-6 lg:px-8 h-14 flex items-center justify-between">
            <div class="flex items-center gap-4">
                <a href="{{ route('admin.dashboard') }}" class="font-bold text-lg text-brand-green">
                    {{ __('messages.admin.title') }}
                </a>
                <a href="{{ route('home') }}" class="text-xs text-slate-300 hover:text-white underline">
                    {{ __('nav.home') }}
                </a>
            </div>

            <div class="flex items-center gap-4 text-sm">
                <span class="text-slate-300">{{ auth()->user()?->name }}</span>
                <form method="POST" action="{{ route('admin.logout') }}">
                    @csrf
                    <button type="submit" class="px-3 py-1.5 rounded-sm bg-slate-800 hover:bg-slate-700 text-slate-100 text-xs font-medium cursor-pointer">
                        {{ __('nav.logout') }}
                    </button>
                </form>
            </div>
        </div>
    </header>

    <main class="flex-1 max-w-[1440px] w-full mx-auto px-4 sm:px-6 lg:px-8 py-8">
        {{ $slot }}
    </main>
</body>
</html>
