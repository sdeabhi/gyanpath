<x-admin-layout :title="__('admin.dashboard.title')">
    <x-admin.page-header
        :title="__('admin.dashboard.title')"
        :subtitle="__('admin.dashboard.subtitle')"
    >
        <x-slot:actions>
            <x-ui.button :href="route('admin.lessons.index')" variant="primary" icon="article">
                {{ __('admin.nav.lessons') }}
            </x-ui.button>
            <x-ui.button :href="route('admin.pages.index')" variant="secondary" icon="description">
                {{ __('admin.nav.pages') }}
            </x-ui.button>
            <x-ui.button :href="route('admin.media.index')" variant="secondary" icon="perm_media">
                {{ __('admin.nav.media') }}
            </x-ui.button>
            <x-ui.button :href="route('admin.settings.index')" variant="secondary" icon="settings">
                {{ __('admin.nav.settings') }}
            </x-ui.button>
        </x-slot:actions>
    </x-admin.page-header>

    {{-- KPI Stat Cards --}}
    <section aria-label="Platform Statistics" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-gutter-md mb-gutter-xl">
        @foreach ($kpiCards as $card)
            <x-admin.stat-card
                :label="$card['label']"
                :value="$card['value']"
                :icon="$card['icon']"
                :meta="$card['meta']"
                :href="$card['href']"
            />
        @endforeach
    </section>

    <div class="grid grid-cols-1 xl:grid-cols-12 gap-gutter-lg">
        {{-- Left Main Column: Content Status + Recent Lessons --}}
        <div class="xl:col-span-8 flex flex-col gap-gutter-lg">
            <section>
                <h2 class="text-lg font-semibold text-on-surface mb-gutter-sm">
                    {{ __('admin.dashboard.content_health') }}
                </h2>

                <x-admin.data-table :headers="[
                    __('admin.dashboard.module'),
                    __('admin.dashboard.total'),
                    __('admin.dashboard.published'),
                    __('admin.dashboard.draft'),
                    __('admin.dashboard.archived'),
                    __('admin.dashboard.action'),
                ]">
                    @foreach ($breakdown as $row)
                        <tr class="hover:bg-surface-low">
                            <td class="px-gutter-md py-gutter-sm font-medium text-on-surface">
                                <div class="flex items-center gap-gutter-sm">
                                    <span class="material-symbols-outlined text-[18px] text-primary" aria-hidden="true">{{ $row['icon'] }}</span>
                                    <span>{{ __($row['label']) }}</span>
                                </div>
                            </td>
                            <td class="px-gutter-md py-gutter-sm tabular-nums font-semibold">{{ $row['total'] }}</td>
                            <td class="px-gutter-md py-gutter-sm tabular-nums">
                                <x-admin.status-badge status="published" :label="(string) $row['published']" />
                            </td>
                            <td class="px-gutter-md py-gutter-sm tabular-nums">
                                <x-admin.status-badge status="draft" :label="(string) $row['draft']" />
                            </td>
                            <td class="px-gutter-md py-gutter-sm tabular-nums">
                                <x-admin.status-badge status="archived" :label="(string) $row['archived']" />
                            </td>
                            <td class="px-gutter-md py-gutter-sm">
                                <a href="{{ route($row['route']) }}" class="text-xs font-semibold text-primary hover:underline">
                                    {{ __('admin.dashboard.manage') }}
                                </a>
                            </td>
                        </tr>
                    @endforeach
                </x-admin.data-table>
            </section>

            <section>
                <div class="flex items-center justify-between mb-gutter-sm">
                    <h2 class="text-lg font-semibold text-on-surface">
                        {{ __('admin.dashboard.recent_lessons') }}
                    </h2>
                    <a href="{{ route('admin.lessons.index') }}" class="text-xs font-semibold text-primary hover:underline">
                        {{ __('messages.view_all') }}
                    </a>
                </div>

                @if ($recentLessons->isNotEmpty())
                    <x-admin.data-table :headers="[
                        __('admin.modules.name'),
                        __('admin.nav.subjects'),
                        __('admin.modules.status'),
                        __('admin.modules.updated'),
                    ]">
                        @foreach ($recentLessons as $lesson)
                            <tr class="hover:bg-surface-low">
                                <td class="px-gutter-md py-gutter-sm">
                                    <div class="font-medium text-on-surface">{{ $lesson->title_en }}</div>
                                    @if ($lesson->title_hi)
                                        <div class="text-xs text-on-surface-variant">{{ $lesson->title_hi }}</div>
                                    @endif
                                </td>
                                <td class="px-gutter-md py-gutter-sm text-on-surface-variant">
                                    {{ $lesson->topic?->chapter?->subject?->name_en ?? '—' }}
                                </td>
                                <td class="px-gutter-md py-gutter-sm">
                                    <x-admin.status-badge :status="$lesson->status" />
                                </td>
                                <td class="px-gutter-md py-gutter-sm text-xs text-on-surface-variant whitespace-nowrap">
                                    {{ $lesson->updated_at?->diffForHumans() ?? '—' }}
                                </td>
                            </tr>
                        @endforeach
                    </x-admin.data-table>
                @else
                    <x-ui.empty-state :message="__('admin.dashboard.no_lessons')" icon="article" />
                @endif
            </section>
        </div>

        {{-- Right Column: Recent Quizzes, Quick Links, System Info --}}
        <div class="xl:col-span-4 flex flex-col gap-gutter-lg">
            <section class="rounded-sm border border-outline-variant bg-surface p-gutter-md">
                <div class="flex items-center justify-between mb-gutter-sm">
                    <h2 class="text-base font-semibold text-on-surface">{{ __('admin.dashboard.recent_quizzes') }}</h2>
                    <a href="{{ route('admin.quizzes.index') }}" class="text-xs font-semibold text-primary hover:underline">
                        {{ __('messages.view_all') }}
                    </a>
                </div>

                @if ($recentQuizzes->isNotEmpty())
                    <ul class="divide-y divide-outline-variant">
                        @foreach ($recentQuizzes as $quiz)
                            <li class="py-gutter-sm flex items-start justify-between gap-gutter-sm">
                                <div>
                                    <div class="text-sm font-medium text-on-surface">{{ $quiz->title_en }}</div>
                                    <div class="text-xs text-on-surface-variant">
                                        {{ $quiz->subject?->name_en ?? '—' }} &bull; {{ __('messages.questions_count', ['count' => $quiz->questions_count]) }}
                                    </div>
                                </div>
                                <x-admin.status-badge :status="$quiz->status" />
                            </li>
                        @endforeach
                    </ul>
                @else
                    <x-ui.empty-state :message="__('admin.dashboard.no_quizzes')" icon="quiz" />
                @endif
            </section>

            <section class="rounded-sm border border-outline-variant bg-surface p-gutter-md">
                <h2 class="text-base font-semibold text-on-surface mb-gutter-sm">{{ __('admin.dashboard.system_info') }}</h2>
                <dl class="divide-y divide-outline-variant text-sm">
                    @foreach ($systemInfo as $info)
                        <div class="py-gutter-xs flex items-center justify-between gap-gutter-sm">
                            <dt class="text-on-surface-variant">{{ $info['label'] }}</dt>
                            <dd class="font-mono text-xs font-medium text-on-surface">{{ $info['value'] }}</dd>
                        </div>
                    @endforeach
                </dl>
            </section>
        </div>
    </div>
</x-admin-layout>
