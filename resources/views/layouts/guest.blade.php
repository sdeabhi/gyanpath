@props(['title' => null])
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="robots" content="noindex, nofollow">
    <title>{{ $title ? "{$title} | " . config('app.name', 'GyanPath') : config('app.name', 'GyanPath') }}</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Noto+Sans+Devanagari:wght@400;500;600;700&display=swap" rel="stylesheet">

    <script nonce="{{ $cspNonce ?? '' }}">
        if (localStorage.getItem('gyanpath_theme') === 'dark') {
            document.documentElement.classList.add('dark');
        }
    </script>

    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @endif
</head>
<body class="min-h-screen bg-background text-on-background flex flex-col justify-center items-center p-4 antialiased">
    <div class="w-full max-w-md">
        <div class="text-center mb-6">
            <a href="{{ route('home') }}" class="inline-flex items-center gap-2 text-2xl font-bold text-primary">
                <span class="inline-flex h-8 w-8 items-center justify-center rounded-sm bg-brand-green text-white text-sm font-bold">GP</span>
                <span>{{ config('app.name', 'GyanPath') }}</span>
            </a>
        </div>

        <div class="bg-surface border border-outline-variant rounded-lg p-6 sm:p-8">
            {{ $slot }}
        </div>
    </div>
</body>
</html>
