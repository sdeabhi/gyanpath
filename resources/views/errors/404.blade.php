<x-guest-layout title="404">
    <div class="text-center flex flex-col items-center gap-gutter-sm">
        <div class="text-4xl font-bold text-primary">404</div>
        <h1 class="text-lg font-semibold text-on-surface">Page Not Found</h1>
        <p class="text-sm text-on-surface-variant mb-gutter-sm">The page you are looking for could not be found.</p>
        <x-ui.button :href="route('home')" variant="primary">
            {{ __('nav.home') }}
        </x-ui.button>
    </div>
</x-guest-layout>
