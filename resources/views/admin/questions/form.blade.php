<x-admin-layout :title="$isEdit ? __('admin.form.edit_title', ['item' => 'Question']) : __('admin.form.create_title', ['item' => 'Question'])">
    <x-admin.page-header :title="$isEdit ? __('admin.form.edit_title', ['item' => 'Question']) : __('admin.form.create_title', ['item' => 'Question'])">
        <x-slot:actions>
            <x-ui.button :href="route('admin.questions.index')" variant="secondary" icon="arrow_back">
                {{ __('admin.actions.cancel') }}
            </x-ui.button>
        </x-slot:actions>
    </x-admin.page-header>

    <form method="POST" action="{{ $isEdit ? route('admin.questions.update', $question) : route('admin.questions.store') }}" class="flex flex-col gap-gutter-lg max-w-5xl">
        @csrf
        @if ($isEdit)
            @method('PUT')
        @endif

        <x-admin.form.errors />

        <x-admin.form.section :title="__('admin.form.basic_section')">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-gutter-md">
                <x-admin.form.select name="subject_id" :label="__('admin.form.subject')" :options="$subjects" :selected="$question->subject_id" :placeholder="__('admin.form.select_placeholder')" />
                <x-admin.form.select name="chapter_id" :label="__('admin.form.chapter')" :options="$chapters" :selected="$question->chapter_id" :placeholder="__('admin.form.select_placeholder')" />
                <x-admin.form.select name="topic_id" :label="__('admin.form.topic')" :options="$topics" :selected="$question->topic_id" :placeholder="__('admin.form.select_placeholder')" />
            </div>
        </x-admin.form.section>

        <x-admin.form.section :title="__('admin.form.content_section')">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-gutter-md">
                <x-admin.form.textarea name="question_en" :label="__('admin.form.question_en')" :value="$question->question_en" :rows="4" required />
                <x-admin.form.textarea name="question_hi" :label="__('admin.form.question_hi')" :value="$question->question_hi" :rows="4" />
                <x-admin.form.textarea name="explanation_en" :label="__('admin.form.explanation_en')" :value="$question->explanation_en" :rows="3" />
                <x-admin.form.textarea name="explanation_hi" :label="__('admin.form.explanation_hi')" :value="$question->explanation_hi" :rows="3" />
            </div>
        </x-admin.form.section>

        <x-admin.form.section :title="__('admin.form.publishing_section')">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-gutter-md">
                <x-admin.form.select name="difficulty" :label="__('admin.form.difficulty')" :options="$difficultyOptions" :selected="$question->difficulty" required />
                <x-admin.form.select name="status" :label="__('admin.form.status')" :options="$statusOptions" :selected="$question->status" required />
            </div>
        </x-admin.form.section>

        <x-admin.form.actions
            :submit-label="$isEdit ? __('admin.actions.update') : __('admin.actions.save')"
            :cancel-href="route('admin.questions.index')"
        />
    </form>
</x-admin-layout>
