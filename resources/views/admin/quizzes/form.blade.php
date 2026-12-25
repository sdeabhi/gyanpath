<x-admin-layout :title="$isEdit ? __('admin.form.edit_title', ['item' => 'Quiz']) : __('admin.form.create_title', ['item' => 'Quiz'])">
    <x-admin.page-header :title="$isEdit ? __('admin.form.edit_title', ['item' => 'Quiz']) : __('admin.form.create_title', ['item' => 'Quiz'])">
        <x-slot:actions>
            <x-ui.button :href="route('admin.quizzes.index')" variant="secondary" icon="arrow_back">
                {{ __('admin.actions.cancel') }}
            </x-ui.button>
        </x-slot:actions>
    </x-admin.page-header>

    <form method="POST" action="{{ $isEdit ? route('admin.quizzes.update', $quiz) : route('admin.quizzes.store') }}" class="flex flex-col gap-gutter-lg max-w-5xl">
        @csrf
        @if ($isEdit)
            @method('PUT')
        @endif

        <x-admin.form.errors />

        <x-admin.form.section :title="__('admin.form.content_section')">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-gutter-md">
                <x-admin.form.select name="subject_id" :label="__('admin.form.subject')" :options="$subjects" :selected="$quiz->subject_id" :placeholder="__('admin.form.select_placeholder')" />
                <x-admin.form.select name="chapter_id" :label="__('admin.form.chapter')" :options="$chapters" :selected="$quiz->chapter_id" :placeholder="__('admin.form.select_placeholder')" />
                <x-admin.form.input name="title_en" :label="__('admin.form.title_en')" :value="$quiz->title_en" required />
                <x-admin.form.input name="title_hi" :label="__('admin.form.title_hi')" :value="$quiz->title_hi" />
                <x-admin.form.textarea name="description_en" :label="__('admin.form.description_en')" :value="$quiz->description_en" :rows="3" />
                <x-admin.form.textarea name="description_hi" :label="__('admin.form.description_hi')" :value="$quiz->description_hi" :rows="3" />
            </div>
        </x-admin.form.section>

        <x-admin.form.section :title="__('admin.form.publishing_section')">
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-gutter-md">
                <x-admin.form.input name="slug" :label="__('admin.form.slug')" :value="$quiz->slug" :help="__('admin.form.slug_help')" />
                <x-admin.form.select name="status" :label="__('admin.form.status')" :options="$statusOptions" :selected="$quiz->status" required />
                <x-admin.form.input name="duration_minutes" type="number" min="1" :label="__('admin.form.duration_minutes')" :value="$quiz->duration_minutes ?? 15" required />
                <x-admin.form.input name="sort_order" type="number" min="0" :label="__('admin.form.sort_order')" :value="$quiz->sort_order ?? 0" required />
                <x-admin.form.input name="total_marks" type="number" min="1" :label="__('admin.form.total_marks')" :value="$quiz->total_marks ?? 10" required />
                <x-admin.form.input name="passing_score" type="number" min="0" :label="__('admin.form.passing_score')" :value="$quiz->passing_score ?? 4" required />
                <div class="sm:col-span-2 flex items-center pt-4">
                    <x-admin.form.checkbox name="is_shuffled" :label="__('admin.form.is_shuffled')" :checked="$quiz->is_shuffled" :help="__('admin.form.is_shuffled_help')" />
                </div>
            </div>
        </x-admin.form.section>

        @if ($questions->isNotEmpty())
            <x-admin.form.section :title="__('admin.form.attached_questions')">
                <div class="max-h-72 overflow-y-auto divide-y divide-outline-variant rounded-sm border border-outline-variant">
                    @foreach ($questions as $question)
                        <label class="flex items-start gap-gutter-sm px-gutter-md py-gutter-sm text-sm text-on-surface hover:bg-surface-low cursor-pointer">
                            <input
                                type="checkbox"
                                name="questions[]"
                                value="{{ $question->id }}"
                                @checked(in_array($question->id, old('questions', $selectedQuestions)))
                                class="mt-0.5 h-4 w-4 rounded-sm border-outline-variant text-primary"
                            >
                            <span>#{{ $question->id }} — {{ $question->question_en }}</span>
                        </label>
                    @endforeach
                </div>
            </x-admin.form.section>
        @endif

        <x-admin.form.seo-fields :model="$quiz" />

        <x-admin.form.actions
            :submit-label="$isEdit ? __('admin.actions.update') : __('admin.actions.save')"
            :cancel-href="route('admin.quizzes.index')"
        />
    </form>
</x-admin-layout>
