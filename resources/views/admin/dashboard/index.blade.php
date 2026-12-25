<x-admin-layout :title="__('nav.dashboard')">
    <div class="mb-gutter-lg">
        <h1 class="text-2xl font-bold text-on-surface">{{ __('messages.admin.welcome') }}</h1>
        <p class="text-sm text-on-surface-variant mt-1">{{ __('messages.admin.subtitle') }}</p>
    </div>

    <div class="grid grid-cols-2 sm:grid-cols-4 lg:grid-cols-7 gap-gutter-md">
        @foreach ($stats as $label => $count)
            <x-subject.stat-card :label="ucfirst($label)" :value="$count" />
        @endforeach
    </div>
</x-admin-layout>
