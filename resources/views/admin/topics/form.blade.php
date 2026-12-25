<x-admin-layout :title="$isEdit ? __('admin.form.edit_title', ['item' => 'Topic']) : __('admin.form.create_title', ['item' => 'Topic'])">
    <x-admin.page-header :title="$isEdit ? __('admin.form.edit_title', ['item' => 'Topic']) : __('admin.form.create_title', ['item' => 'Topic'])">
        <x-slot:actions>
            <x-ui.button :href="route('admin.topics.index')" variant="secondary" icon="arrow_back">
                {{ __('admin.actions.cancel') }}
            </x-ui.button>
        </x-slot:actions>
    </x-admin.page-header>

    <form method="POST" action="{{ $isEdit ? route('admin.topics.update', $topic) : route('admin.topics.store') }}" class="flex flex-col gap-gutter-lg max-w-4xl">
        @csrf
        @if ($isEdit)
            @method('PUT')
        @endif

        <x-admin.form.errors />

        <x-admin.form.section :title="__('admin.form.content_section')">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-gutter-md">
                <x-admin.form.select name="chapter_id" :label="__('admin.form.chapter')" :options="$chapters" :selected="$topic->chapter_id" :placeholder="__('admin.form.select_placeholder')" required />
                <x-admin.form.input name="slug" :label="__('admin.form.slug')" :value="$topic->slug" :help="__('admin.form.slug_help')" />
                <x-admin.form.input name="title_en" :label="__('admin.form.title_en')" :value="$topic->title_en" required />
                <x-admin.form.input name="title_hi" :label="__('admin.form.title_hi')" :value="$topic->title_hi" />
                <x-admin.form.textarea name="description_en" :label="__('admin.form.description_en')" :value="$topic->description_en" :rows="3" />
                <x-admin.form.textarea name="description_hi" :label="__('admin.form.description_hi')" :value="$topic->description_hi" :rows="3" />
            </div>
        </x-admin.form.section>

        <x-admin.form.section :title="__('admin.form.publishing_section')">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-gutter-md">
                <x-admin.form.select name="status" :label="__('admin.form.status')" :options="$statusOptions" :selected="$topic->status" required />
                <x-admin.form.input name="sort_order" type="number" min="0" :label="__('admin.form.sort_order')" :value="$topic->sort_order ?? 0" required />
            </div>
        </x-admin.form.section>

        <x-admin.form.actions
            :submit-label="$isEdit ? __('admin.actions.update') : __('admin.actions.save')"
            :cancel-href="route('admin.topics.index')"
        />
    </form>
</x-admin-layout>
