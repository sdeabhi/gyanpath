<x-admin-layout :title="$isEdit ? __('admin.form.edit_title', ['item' => 'Category']) : __('admin.form.create_title', ['item' => 'Category'])">
    <x-admin.page-header :title="$isEdit ? __('admin.form.edit_title', ['item' => 'Category']) : __('admin.form.create_title', ['item' => 'Category'])">
        <x-slot:actions>
            <x-ui.button :href="route('admin.categories.index')" variant="secondary" icon="arrow_back">
                {{ __('admin.actions.cancel') }}
            </x-ui.button>
        </x-slot:actions>
    </x-admin.page-header>

    <form method="POST" action="{{ $isEdit ? route('admin.categories.update', $category) : route('admin.categories.store') }}" class="flex flex-col gap-gutter-lg max-w-4xl">
        @csrf
        @if ($isEdit)
            @method('PUT')
        @endif

        <x-admin.form.errors />

        <x-admin.form.section :title="__('admin.form.content_section')">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-gutter-md">
                <x-admin.form.input name="name_en" :label="__('admin.form.name_en')" :value="$category->name_en" required />
                <x-admin.form.input name="name_hi" :label="__('admin.form.name_hi')" :value="$category->name_hi" />
                <x-admin.form.textarea name="description_en" :label="__('admin.form.description_en')" :value="$category->description_en" :rows="3" />
                <x-admin.form.textarea name="description_hi" :label="__('admin.form.description_hi')" :value="$category->description_hi" :rows="3" />
            </div>
        </x-admin.form.section>

        <x-admin.form.section :title="__('admin.form.publishing_section')">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-gutter-md">
                <x-admin.form.input name="slug" :label="__('admin.form.slug')" :value="$category->slug" :help="__('admin.form.slug_help')" />
                <x-admin.form.select name="status" :label="__('admin.form.status')" :options="$statusOptions" :selected="$category->status" required />
                <x-admin.form.input name="sort_order" type="number" min="0" :label="__('admin.form.sort_order')" :value="$category->sort_order ?? 0" required />
            </div>
        </x-admin.form.section>

        <x-admin.form.seo-fields :model="$category" />

        <x-admin.form.actions
            :submit-label="$isEdit ? __('admin.actions.update') : __('admin.actions.save')"
            :cancel-href="route('admin.categories.index')"
        />
    </form>
</x-admin-layout>
