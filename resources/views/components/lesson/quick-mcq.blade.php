@props(['question'])

<section id="practice-mcqs" class="border border-outline-variant rounded-sm p-gutter-md sm:p-gutter-lg flex flex-col gap-gutter-md bg-surface">
    <div class="flex items-center justify-between gap-gutter-sm">
        <h2 class="text-lg sm:text-xl font-semibold text-on-surface">{{ __('messages.lesson.quick_mcq_title') }}</h2>
        <span class="text-xs font-medium text-primary">{{ __('messages.lesson.quick_mcq_badge') }}</span>
    </div>

    <p class="text-[15px] leading-[24px] text-on-surface font-medium">
        {{ $question->question_text }}
    </p>

    <div
        class="grid grid-cols-1 sm:grid-cols-2 gap-gutter-sm"
        data-mcq-group
        data-correct-msg="{{ __('messages.lesson.correct_feedback') }}"
        data-incorrect-msg="{{ __('messages.lesson.incorrect_feedback') }}"
    >
        @foreach ($question->options as $index => $option)
            @php
                $letter = chr(65 + $index);
            @endphp
            <button
                type="button"
                data-mcq-option
                data-correct="{{ $option->is_correct ? '1' : '0' }}"
                class="min-h-[44px] px-gutter-md py-gutter-sm rounded-sm border border-outline-variant text-left text-sm text-on-surface hover:border-primary cursor-pointer"
            >
                {{ $letter }}. {{ $option->option_text }}
            </button>
        @endforeach
    </div>

    <p data-mcq-feedback hidden class="text-sm px-gutter-md py-gutter-sm rounded-sm"></p>
</section>
