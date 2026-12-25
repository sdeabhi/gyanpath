<x-guest-layout title="500">
    <div class="text-center flex flex-col items-center gap-gutter-sm">
        <div class="text-4xl font-bold text-error">500</div>
        <h1 class="text-lg font-semibold text-on-surface">Server Error</h1>
        <p class="text-sm text-on-surface-variant mb-gutter-sm">Something went wrong on our end. Please try again later.</p>
        <x-ui.button :href="route('home')" variant="primary">
            {{ __('nav.home') }}
        </x-ui.button>
    </div>
</x-guest-layout>
