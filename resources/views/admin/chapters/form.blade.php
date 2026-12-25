<x-admin-layout :title="$isEdit ? __('admin.form.edit_title', ['item' => 'Chapter']) : __('admin.form.create_title', ['item' => 'Chapter'])">
    <x-admin.page-header :title="$isEdit ? __('admin.form.edit_title', ['item' => 'Chapter']) : __('admin.form.create_title', ['item' => 'Chapter'])">
        <x-slot:actions>
            <x-ui.button :href="route('admin.chapters.index')" variant="secondary" icon="arrow_back">
                {{ __('admin.actions.cancel') }}
            </x-ui.button>
        </x-slot:actions>
    </x-admin.page-header>

    <form method="POST" action="{{ $isEdit ? route('admin.chapters.update', $chapter) : route('admin.chapters.store') }}" class="flex flex-col gap-gutter-lg max-w-4xl">
        @csrf
        @if ($isEdit)
            @method('PUT')
        @endif

        <x-admin.form.errors />

        <x-admin.form.section :title="__('admin.form.content_section')">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-gutter-md">
                <x-admin.form.select name="subject_id" :label="__('admin.form.subject')" :options="$subjects" :selected="$chapter->subject_id" :placeholder="__('admin.form.select_placeholder')" required />
                <x-admin.form.input name="slug" :label="__('admin.form.slug')" :value="$chapter->slug" :help="__('admin.form.slug_help')" />
                <x-admin.form.input name="title_en" :label="__('admin.form.title_en')" :value="$chapter->title_en" required />
                <x-admin.form.input name="title_hi" :label="__('admin.form.title_hi')" :value="$chapter->title_hi" />
                <x-admin.form.textarea name="description_en" :label="__('admin.form.description_en')" :value="$chapter->description_en" :rows="3" />
                <x-admin.form.textarea name="description_hi" :label="__('admin.form.description_hi')" :value="$chapter->description_hi" :rows="3" />
            </div>
        </x-admin.form.section>

        <x-admin.form.section :title="__('admin.form.publishing_section')">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-gutter-md">
                <x-admin.form.select name="status" :label="__('admin.form.status')" :options="$statusOptions" :selected="$chapter->status" required />
                <x-admin.form.input name="sort_order" type="number" min="0" :label="__('admin.form.sort_order')" :value="$chapter->sort_order ?? 0" required />
            </div>
        </x-admin.form.section>

        <x-admin.form.seo-fields :model="$chapter" />

        <x-admin.form.actions
            :submit-label="$isEdit ? __('admin.actions.update') : __('admin.actions.save')"
            :cancel-href="route('admin.chapters.index')"
        />
    </form>
</x-admin-layout>
