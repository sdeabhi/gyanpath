@props(['seo' => null])

@php
    $resolvedTitle = $seo?->resolvedTitle() ?? config('app.name', 'GyanPath');
    $resolvedDescription = $seo?->description
        ?: (\App\Models\SiteSetting::getValue('default_meta_description') ?? __('messages.seo.home_description'));
    $resolvedCanonical = $seo?->resolvedCanonical() ?? url()->current();
    $resolvedOgType = $seo?->ogType ?? 'website';
    $resolvedRobots = app()->isProduction()
        ? ($seo?->robots ?? 'index, follow')
        : 'noindex, nofollow, noarchive, nosnippet';
@endphp

<title>{{ $resolvedTitle }}</title>
<meta name="description" content="{{ $resolvedDescription }}">
<meta name="robots" content="{{ $resolvedRobots }}">
<link rel="canonical" href="{{ $resolvedCanonical }}">

<meta property="og:title" content="{{ $resolvedTitle }}">
<meta property="og:description" content="{{ $resolvedDescription }}">
<meta property="og:type" content="{{ $resolvedOgType }}">
<meta property="og:url" content="{{ $resolvedCanonical }}">
<meta property="og:site_name" content="{{ config('app.name', 'GyanPath') }}">
<meta property="og:locale" content="{{ app()->getLocale() === 'hi' ? 'hi_IN' : 'en_IN' }}">

<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="{{ $resolvedTitle }}">
<meta name="twitter:description" content="{{ $resolvedDescription }}">
