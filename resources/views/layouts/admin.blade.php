@props(['title' => null])
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="robots" content="noindex, nofollow">
    <title>{{ $title ? "{$title} | " . __('admin.panel_title') : __('admin.panel_title') }}</title>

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
<body class="min-h-screen bg-background text-on-background flex flex-col antialiased">
    <x-admin.topbar />

    <div class="max-w-[1440px] w-full mx-auto flex-1 grid grid-cols-1 lg:grid-cols-[260px_minmax(0,1fr)]">
        <x-admin.sidebar />

        <main id="admin-main-content" class="min-w-0 px-gutter-md py-gutter-lg sm:px-gutter-lg lg:px-gutter-xl">
            {{ $slot }}
        </main>
    </div>
</body>
</html>
