<x-admin-layout :title="$isEdit ? __('admin.form.edit_title', ['item' => 'Tag']) : __('admin.form.create_title', ['item' => 'Tag'])">
    <x-admin.page-header :title="$isEdit ? __('admin.form.edit_title', ['item' => 'Tag']) : __('admin.form.create_title', ['item' => 'Tag'])">
        <x-slot:actions>
            <x-ui.button :href="route('admin.tags.index')" variant="secondary" icon="arrow_back">
                {{ __('admin.actions.cancel') }}
            </x-ui.button>
        </x-slot:actions>
    </x-admin.page-header>

    <form method="POST" action="{{ $isEdit ? route('admin.tags.update', $tag) : route('admin.tags.store') }}" class="flex flex-col gap-gutter-lg max-w-2xl">
        @csrf
        @if ($isEdit)
            @method('PUT')
        @endif

        <x-admin.form.errors />

        <x-admin.form.section :title="__('admin.form.basic_section')">
            <div class="grid grid-cols-1 gap-gutter-md">
                <x-admin.form.input name="name_en" :label="__('admin.form.name_en')" :value="$tag->name_en" required />
                <x-admin.form.input name="name_hi" :label="__('admin.form.name_hi')" :value="$tag->name_hi" />
                <x-admin.form.input name="slug" :label="__('admin.form.slug')" :value="$tag->slug" :help="__('admin.form.slug_help')" />
            </div>
        </x-admin.form.section>

        <x-admin.form.actions
            :submit-label="$isEdit ? __('admin.actions.update') : __('admin.actions.save')"
            :cancel-href="route('admin.tags.index')"
        />
    </form>
</x-admin-layout>
