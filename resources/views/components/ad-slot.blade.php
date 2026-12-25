@props([
    'label' => 'Resource Slot',
    'dimensions' => '728×90 Leaderboard',
])

@if (\App\Models\SiteSetting::getBool('ads_enabled', true))
    <section aria-label="{{ $label }}" class="max-w-[1440px] mx-auto px-gutter-lg pb-gutter-xl">
        <div class="flex flex-col items-center gap-gutter-xs">
            <span class="text-xs font-medium uppercase tracking-wider text-on-surface-variant">{{ $label }}</span>
            <div class="w-full max-w-[728px] min-h-22 rounded-sm border border-dashed border-outline-variant bg-surface flex items-center justify-center px-gutter-md py-gutter-sm text-center">
                <span class="font-mono text-sm text-on-surface-variant">{{ $dimensions }}</span>
            </div>
        </div>
    </section>
@endif
