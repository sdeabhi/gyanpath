<x-admin-layout :title="__('admin.nav.media')">
    <x-admin.page-header
        :title="__('admin.nav.media')"
        :subtitle="__('admin.media.subtitle')"
    >
        <x-slot:actions>
            <x-ui.button :href="route('admin.dashboard')" variant="secondary" icon="arrow_back">
                {{ __('admin.modules.back_to_dashboard') }}
            </x-ui.button>
        </x-slot:actions>
    </x-admin.page-header>

    @if (session('success'))
        <div class="mb-gutter-md">
            <x-ui.alert variant="success">{{ session('success') }}</x-ui.alert>
        </div>
    @endif

    @if (session('error'))
        <div class="mb-gutter-md">
            <x-ui.alert variant="error">{{ session('error') }}</x-ui.alert>
        </div>
    @endif

    <form
        method="POST"
        action="{{ route('admin.media.store') }}"
        enctype="multipart/form-data"
        class="mb-gutter-xl rounded-sm border border-outline-variant bg-surface p-gutter-lg space-y-gutter-md"
    >
        @csrf
        <x-admin.form.errors />

        <div class="flex flex-col sm:flex-row sm:items-end gap-gutter-md">
            <div class="flex-1 flex flex-col gap-1">
                <label for="media-file-input" class="text-sm font-medium text-on-surface">
                    {{ __('admin.media.upload_label') }}
                </label>
                <input
                    id="media-file-input"
                    type="file"
                    name="file"
                    accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp"
                    required
                    class="w-full min-h-[44px] rounded-sm border border-outline-variant bg-surface px-gutter-sm py-2 text-sm text-on-surface focus:border-primary focus:outline-none"
                >
                <p class="text-xs text-on-surface-variant">{{ __('admin.media.upload_help') }}</p>
            </div>

            <x-ui.button type="submit" variant="primary" icon="upload" class="min-h-[44px] shrink-0">
                {{ __('admin.media.upload_button') }}
            </x-ui.button>
        </div>
    </form>

    @if ($files->isNotEmpty())
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-gutter-md">
            @foreach ($files as $file)
                <article class="rounded-sm border border-outline-variant bg-surface overflow-hidden flex flex-col">
                    <div class="aspect-video bg-surface-container flex items-center justify-center overflow-hidden">
                        <img
                            src="{{ $file['url'] }}"
                            alt="{{ $file['filename'] }}"
                            loading="lazy"
                            class="w-full h-full object-cover"
                        >
                    </div>

                    <div class="p-gutter-sm flex flex-col gap-gutter-xs flex-1">
                        <p class="font-mono text-xs text-on-surface truncate" title="{{ $file['filename'] }}">{{ $file['filename'] }}</p>
                        <p class="text-xs text-on-surface-variant tabular-nums">{{ $file['size_kb'] }} KB &bull; {{ $file['modified_at'] }}</p>

                        <div class="mt-auto pt-gutter-xs flex items-center justify-between gap-gutter-xs">
                            <button
                                type="button"
                                data-copy-url="{{ $file['url'] }}"
                                data-copied-label="{{ __('admin.media.copied') }}"
                                class="inline-flex items-center gap-1 min-h-[34px] px-gutter-sm rounded-sm border border-outline-variant text-xs font-medium text-on-surface hover:border-primary hover:text-primary cursor-pointer"
                            >
                                <span class="material-symbols-outlined text-[15px]" aria-hidden="true">content_copy</span>
                                <span data-copy-label>{{ __('admin.media.copy_url') }}</span>
                            </button>

                            <form
                                method="POST"
                                action="{{ route('admin.media.destroy', $file['filename']) }}"
                                data-confirm="{{ __('admin.actions.confirm_delete') }}"
                            >
                                @csrf
                                @method('DELETE')
                                <button
                                    type="submit"
                                    aria-label="{{ __('admin.actions.delete') }}"
                                    class="inline-flex items-center justify-center min-h-[34px] min-w-[34px] rounded-sm border border-outline-variant text-error hover:bg-error-container cursor-pointer"
                                >
                                    <span class="material-symbols-outlined text-[16px]" aria-hidden="true">delete</span>
                                </button>
                            </form>
                        </div>
                    </div>
                </article>
            @endforeach
        </div>
    @else
        <x-ui.empty-state :message="__('admin.modules.media_empty')" icon="perm_media" />
    @endif
</x-admin-layout>
