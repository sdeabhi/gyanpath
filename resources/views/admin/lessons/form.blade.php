<x-admin-layout :title="$isEdit ? __('admin.form.edit_title', ['item' => 'Lesson']) : __('admin.form.create_title', ['item' => 'Lesson'])">
    <x-admin.page-header :title="$isEdit ? __('admin.form.edit_title', ['item' => 'Lesson']) : __('admin.form.create_title', ['item' => 'Lesson'])">
        <x-slot:actions>
            <x-ui.button :href="route('admin.lessons.index')" variant="secondary" icon="arrow_back">
                {{ __('admin.actions.cancel') }}
            </x-ui.button>
        </x-slot:actions>
    </x-admin.page-header>

    <form method="POST" action="{{ $isEdit ? route('admin.lessons.update', $lesson) : route('admin.lessons.store') }}" class="flex flex-col gap-gutter-lg max-w-5xl">
        @csrf
        @if ($isEdit)
            @method('PUT')
        @endif

        <x-admin.form.errors />

        <x-admin.form.section :title="__('admin.form.basic_section')">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-gutter-md">
                <x-admin.form.select name="topic_id" :label="__('admin.form.topic')" :options="$topics" :selected="$lesson->topic_id" :placeholder="__('admin.form.select_placeholder')" required />
                <x-admin.form.select name="content_type" :label="__('admin.form.content_type')" :options="$contentTypeOptions" :selected="$lesson->content_type" required />
                <x-admin.form.input name="title_en" :label="__('admin.form.title_en')" :value="$lesson->title_en" required />
                <x-admin.form.input name="title_hi" :label="__('admin.form.title_hi')" :value="$lesson->title_hi" />
                <x-admin.form.textarea name="summary_en" :label="__('admin.form.summary_en')" :value="$lesson->summary_en" :rows="2" />
                <x-admin.form.textarea name="summary_hi" :label="__('admin.form.summary_hi')" :value="$lesson->summary_hi" :rows="2" />
            </div>
        </x-admin.form.section>

        <x-admin.form.section :title="__('admin.form.content_section')">
            <div class="grid grid-cols-1 gap-gutter-md">
                <x-admin.form.textarea name="content_en" :label="__('admin.form.content_en')" :value="$lesson->content_en" :rows="8" />
                <x-admin.form.textarea name="content_hi" :label="__('admin.form.content_hi')" :value="$lesson->content_hi" :rows="8" />
            </div>
        </x-admin.form.section>

        <x-admin.form.section :title="__('admin.form.publishing_section')">
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-gutter-md">
                <x-admin.form.input name="slug" :label="__('admin.form.slug')" :value="$lesson->slug" :help="__('admin.form.slug_help')" />
                <x-admin.form.select name="status" :label="__('admin.form.status')" :options="$statusOptions" :selected="$lesson->status" required />
                <x-admin.form.input name="reading_time_minutes" type="number" min="1" :label="__('admin.form.reading_time')" :value="$lesson->reading_time_minutes ?? 5" required />
                <x-admin.form.input name="sort_order" type="number" min="0" :label="__('admin.form.sort_order')" :value="$lesson->sort_order ?? 0" required />
            </div>

            @if ($tags->isNotEmpty())
                <div class="pt-gutter-sm">
                    <span class="block text-sm font-medium text-on-surface mb-gutter-xs">{{ __('admin.form.tags') }}</span>
                    <div class="flex flex-wrap gap-gutter-sm">
                        @foreach ($tags as $tagId => $tagName)
                            <label class="inline-flex items-center gap-gutter-xs px-gutter-sm py-gutter-xs rounded-sm border border-outline-variant bg-surface-low text-xs font-medium text-on-surface cursor-pointer">
                                <input
                                    type="checkbox"
                                    name="tags[]"
                                    value="{{ $tagId }}"
                                    @checked(in_array($tagId, old('tags', $selectedTags)))
                                    class="h-3.5 w-3.5 rounded-sm border-outline-variant text-primary"
                                >
                                <span>{{ $tagName }}</span>
                            </label>
                        @endforeach
                    </div>
                </div>
            @endif
        </x-admin.form.section>

        <x-admin.form.seo-fields :model="$lesson" />

        <x-admin.form.actions
            :submit-label="$isEdit ? __('admin.actions.update') : __('admin.actions.save')"
            :cancel-href="route('admin.lessons.index')"
        />
    </form>
</x-admin-layout>
