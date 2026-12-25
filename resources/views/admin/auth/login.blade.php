<x-guest-layout :title="__('nav.login')">
    <h1 class="text-xl font-bold text-on-surface mb-1">{{ __('messages.admin.sign_in') }}</h1>
    <p class="text-sm text-on-surface-variant mb-6">{{ __('messages.admin.subtitle') }}</p>

    @if ($errors->any())
        <x-ui.alert variant="error" class="mb-4">
            {{ $errors->first() }}
        </x-ui.alert>
    @endif

    <form method="POST" action="{{ route('admin.login.submit') }}" class="space-y-4">
        @csrf

        <div>
            <label for="email" class="block text-sm font-medium text-on-surface mb-1">
                {{ __('messages.admin.email') }}
            </label>
            <input
                id="email"
                type="email"
                name="email"
                value="{{ old('email') }}"
                required
                autofocus
                class="w-full min-h-[44px] rounded-sm border border-outline-variant bg-surface px-3 py-2 text-sm text-on-surface focus:border-primary focus:outline-none"
            >
        </div>

        <div>
            <label for="password" class="block text-sm font-medium text-on-surface mb-1">
                {{ __('messages.admin.password') }}
            </label>
            <input
                id="password"
                type="password"
                name="password"
                required
                class="w-full min-h-[44px] rounded-sm border border-outline-variant bg-surface px-3 py-2 text-sm text-on-surface focus:border-primary focus:outline-none"
            >
        </div>

        <div class="flex items-center gap-2">
            <input id="remember" type="checkbox" name="remember" value="1" class="rounded-sm border-outline-variant text-primary">
            <label for="remember" class="text-sm text-on-surface-variant">{{ __('messages.admin.remember') }}</label>
        </div>

        <x-ui.button type="submit" variant="primary" class="w-full">
            {{ __('nav.login') }}
        </x-ui.button>
    </form>
</x-guest-layout>
