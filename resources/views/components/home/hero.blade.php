@props(['popularTags' => []])

<section class="bg-surface border-b border-outline-variant py-section">
    <div class="max-w-4xl mx-auto px-gutter-lg text-center flex flex-col items-center gap-gutter-lg">
        <span class="inline-flex items-center gap-gutter-xs px-gutter-md py-gutter-xs rounded-full bg-surface-container text-on-secondary-container text-xs font-medium">
            <span class="material-symbols-outlined text-[16px] text-primary" aria-hidden="true">verified</span>
            SSC &bull; Railway &bull; Banking &bull; UPSSSC &bull; BPSC &bull; Police
        </span>

        <h1 class="text-[30px] leading-[38px] sm:text-[44px] sm:leading-[52px] font-bold tracking-[-0.5px] text-on-surface text-balance">
            {{ __('messages.home.hero_headline') }}
        </h1>

        <p class="text-[17px] leading-[28px] text-on-surface-variant max-w-2xl text-pretty">
            {{ __('messages.tagline') }}
        </p>

        <x-search-box variant="hero" />

        @if (! empty($popularTags))
            <div class="flex flex-wrap items-center justify-center gap-gutter-sm">
                <span class="text-xs font-medium text-on-surface-variant">Popular:</span>
                @foreach ($popularTags as $tag)
                    <a
                        href="{{ route('search', ['q' => $tag]) }}"
                        class="px-gutter-md py-gutter-xs rounded-full bg-surface-container text-on-secondary-container text-xs font-medium hover:border-primary border border-transparent"
                    >
                        {{ $tag }}
                    </a>
                @endforeach
            </div>
        @endif

        <div class="flex flex-wrap items-center justify-center gap-gutter-md pt-gutter-xs">
            <x-ui.button :href="route('categories.index')" variant="primary" icon="arrow_forward" icon-position="right" class="px-gutter-xl">
                {{ __('nav.explore_subjects') }}
            </x-ui.button>

            <x-ui.button :href="route('quizzes.index')" variant="secondary" icon="quiz" class="px-gutter-xl">
                {{ __('messages.home.practice_questions') }}
            </x-ui.button>
        </div>
    </div>
</section>
