<x-app-layout :seo="$seo" :categories="$categories">
    <x-slot:breadcrumbs>
        <x-breadcrumbs :items="[['label' => __('nav.quizzes')]]" />
    </x-slot:breadcrumbs>

    <h1 class="text-2xl font-bold text-on-surface mb-gutter-lg">{{ __('nav.quizzes') }}</h1>

    @if ($quizzes->isNotEmpty())
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-gutter-md items-stretch">
            @foreach ($quizzes as $quiz)
                <x-cards.quiz-card :quiz="$quiz" />
            @endforeach
        </div>

        <div class="mt-gutter-lg">
            <x-ui.pagination :paginator="$quizzes" :show-per-page="false" />
        </div>
    @else
        <x-ui.empty-state />
    @endif
</x-app-layout>
