<x-admin-layout :title="$isEdit ? __('admin.form.edit_title', ['item' => __('admin.form.page')]) : __('admin.form.create_title', ['item' => __('admin.form.page')])">
    <x-admin.page-header :title="$isEdit ? __('admin.form.edit_title', ['item' => __('admin.form.page')]) : __('admin.form.create_title', ['item' => __('admin.form.page')])">
        <x-slot:actions>
            <x-ui.button :href="route('admin.pages.index')" variant="secondary" icon="arrow_back">
                {{ __('admin.actions.cancel') }}
            </x-ui.button>
        </x-slot:actions>
    </x-admin.page-header>

    <form
        method="POST"
        action="{{ $isEdit ? route('admin.pages.update', $page) : route('admin.pages.store') }}"
        class="space-y-6"
    >
        @csrf
        @if ($isEdit)
            @method('PUT')
        @endif

        <x-admin.form.errors />

        <x-admin.form.section :title="__('admin.form.basic_section')">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-gutter-md">
                <x-admin.form.input name="title_en" :label="__('admin.form.title_en')" :value="$page->title_en" :required="true" />
                <x-admin.form.input name="title_hi" :label="__('admin.form.title_hi')" :value="$page->title_hi" />
                <x-admin.form.input name="slug" :label="__('admin.form.slug')" :value="$page->slug" :help="__('admin.form.slug_help')" />
                <div class="grid grid-cols-2 gap-gutter-md">
                    <x-admin.form.select name="status" :label="__('admin.form.status')" :options="$statusOptions" :value="is_object($page->status) ? $page->status->value : $page->status" :required="true" />
                    <x-admin.form.input type="number" name="sort_order" :label="__('admin.form.sort_order')" :value="$page->sort_order" :required="true" />
                </div>
            </div>
        </x-admin.form.section>

        <x-admin.form.section :title="__('admin.form.content_section')">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-gutter-md">
                <x-admin.form.textarea name="description_en" :label="__('admin.form.description_en')" :value="$page->description_en" :rows="3" />
                <x-admin.form.textarea name="description_hi" :label="__('admin.form.description_hi')" :value="$page->description_hi" :rows="3" />
                <x-admin.form.textarea name="content_en" :label="__('admin.form.content_en')" :value="$page->content_en" :rows="10" />
                <x-admin.form.textarea name="content_hi" :label="__('admin.form.content_hi')" :value="$page->content_hi" :rows="10" />
            </div>
        </x-admin.form.section>

        <x-admin.form.seo-fields :model="$page" />

        <x-admin.form.actions :cancel-url="route('admin.pages.index')" :is-edit="$isEdit" />
    </form>
</x-admin-layout>
