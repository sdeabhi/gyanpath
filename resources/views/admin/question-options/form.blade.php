<x-admin-layout :title="$isEdit ? __('admin.form.edit_title', ['item' => 'Question Option']) : __('admin.form.create_title', ['item' => 'Question Option'])">
    <x-admin.page-header :title="$isEdit ? __('admin.form.edit_title', ['item' => 'Question Option']) : __('admin.form.create_title', ['item' => 'Question Option'])">
        <x-slot:actions>
            <x-ui.button :href="route('admin.question-options.index')" variant="secondary" icon="arrow_back">
                {{ __('admin.actions.cancel') }}
            </x-ui.button>
        </x-slot:actions>
    </x-admin.page-header>

    <form method="POST" action="{{ $isEdit ? route('admin.question-options.update', $option) : route('admin.question-options.store') }}" class="flex flex-col gap-gutter-lg max-w-4xl">
        @csrf
        @if ($isEdit)
            @method('PUT')
        @endif

        <x-admin.form.errors />

        <x-admin.form.section :title="__('admin.form.content_section')">
            <div class="grid grid-cols-1 gap-gutter-md">
                <x-admin.form.select name="question_id" :label="__('admin.form.question')" :options="$questions" :selected="$option->question_id" :placeholder="__('admin.form.select_placeholder')" required />
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-gutter-md">
                <x-admin.form.input name="option_en" :label="__('admin.form.option_en')" :value="$option->option_en" required />
                <x-admin.form.input name="option_hi" :label="__('admin.form.option_hi')" :value="$option->option_hi" />
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-gutter-md items-center pt-gutter-xs">
                <x-admin.form.input name="sort_order" type="number" min="0" :label="__('admin.form.sort_order')" :value="$option->sort_order ?? 1" required />
                <div class="pt-4">
                    <x-admin.form.checkbox name="is_correct" :label="__('admin.form.is_correct')" :checked="$option->is_correct" :help="__('admin.form.is_correct_help')" />
                </div>
            </div>
        </x-admin.form.section>

        <x-admin.form.actions
            :submit-label="$isEdit ? __('admin.actions.update') : __('admin.actions.save')"
            :cancel-href="route('admin.question-options.index')"
        />
    </form>
</x-admin-layout>
