<footer class="bg-brand-navy text-white py-section border-t border-outline-variant">
    <div class="max-w-[1440px] mx-auto px-gutter-lg grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-gutter-xl">
        <div class="flex flex-col gap-gutter-sm">
            <div class="flex items-center gap-gutter-sm">
                <span class="inline-flex items-center justify-center w-8 h-8 rounded-sm bg-brand-green text-on-primary-container">
                    <span class="material-symbols-outlined text-[18px]" aria-hidden="true">menu_book</span>
                </span>
                <span class="text-xl font-semibold">{{ config('app.name', 'GyanPath') }}</span>
            </div>
            <p class="text-sm text-brand-navy-muted leading-relaxed">
                {{ __('messages.footer_about') }}
            </p>
        </div>

        <div class="flex flex-col gap-gutter-xs">
            <h3 class="text-sm font-semibold mb-gutter-xs">{{ __('nav.all_subjects') }}</h3>
            <a href="{{ route('subjects.show', 'reasoning') }}" class="text-sm text-brand-navy-muted hover:text-white">{{ __('nav.footer_reasoning') }}</a>
            <a href="{{ route('subjects.show', 'uttar-pradesh-gk') }}" class="text-sm text-brand-navy-muted hover:text-white">{{ __('nav.footer_up_gk') }}</a>
            <a href="{{ route('subjects.show', 'mathematics') }}" class="text-sm text-brand-navy-muted hover:text-white">{{ __('nav.footer_math') }}</a>
            <a href="{{ route('subjects.show', 'english') }}" class="text-sm text-brand-navy-muted hover:text-white">{{ __('nav.footer_languages') }}</a>
        </div>

        <div class="flex flex-col gap-gutter-xs">
            <h3 class="text-sm font-semibold mb-gutter-xs">{{ __('nav.platform') }}</h3>
            <a href="{{ route('pages.about') }}" class="text-sm text-brand-navy-muted hover:text-white">{{ __('nav.about') }}</a>
            <a href="{{ route('pages.contact') }}" class="text-sm text-brand-navy-muted hover:text-white">{{ __('nav.contact') }}</a>
            <a href="{{ route('pages.editorial') }}" class="text-sm text-brand-navy-muted hover:text-white">{{ __('nav.editorial_policy') }}</a>
            <a href="{{ route('sitemap') }}" class="text-sm text-brand-navy-muted hover:text-white">{{ __('nav.sitemap_xml') }}</a>
        </div>

        <div class="flex flex-col gap-gutter-xs">
            <h3 class="text-sm font-semibold mb-gutter-xs">{{ __('nav.legal_admin') }}</h3>
            <a href="{{ route('pages.privacy') }}" class="text-sm text-brand-navy-muted hover:text-white">{{ __('nav.privacy_policy') }}</a>
            <a href="{{ route('pages.terms') }}" class="text-sm text-brand-navy-muted hover:text-white">{{ __('nav.terms') }}</a>
            <a href="{{ route('pages.disclaimer') }}" class="text-sm text-brand-navy-muted hover:text-white">{{ __('nav.disclaimer') }}</a>
            <a href="{{ route('admin.login') }}" class="text-sm text-brand-navy-muted hover:text-white">{{ __('nav.login') }}</a>
        </div>
    </div>

    <div class="max-w-[1440px] mx-auto px-gutter-lg mt-gutter-xl pt-gutter-lg border-t border-brand-navy-hover text-xs text-brand-navy-muted flex flex-col sm:flex-row items-center justify-between gap-gutter-sm">
        <span>&copy; {{ date('Y') }} {{ config('app.name', 'GyanPath') }}. {{ __('messages.copyright') }}</span>
        <span>EN &bull; हिन्दी</span>
    </div>
</footer>
