@php
    $currentLocale = app()->getLocale();
    $locales = config('gyanpath.locales', []);
@endphp

<div class="inline-flex items-center rounded-sm border border-outline-variant bg-surface-low p-0.5 text-xs font-medium" role="group" aria-label="Language Switcher">
    @foreach ($locales as $code => $meta)
        <a
            href="{{ route('locale.switch', $code) }}"
            hreflang="{{ $code }}"
            class="px-2.5 py-1.5 rounded-sm {{ $currentLocale === $code ? 'bg-primary text-on-primary font-semibold' : 'text-on-surface-variant hover:text-on-surface' }}"
        >
            {{ $meta['native'] ?? strtoupper($code) }}
        </a>
    @endforeach
</div>
