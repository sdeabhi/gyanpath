@props([])

<x-admin-layout :title="$title">
    <x-admin.page-header
        :title="$title"
        :subtitle="__('admin.modules.records_count', ['count' => $records->total()])"
    >
        <x-slot:actions>
            <x-ui.button :href="route('admin.dashboard')" variant="secondary" icon="arrow_back">
                {{ __('admin.modules.back_to_dashboard') }}
            </x-ui.button>

            @if (! empty($createUrl))
                <x-ui.button :href="$createUrl" variant="primary" icon="add">
                    {{ __('admin.actions.create') }}
                </x-ui.button>
            @endif
        </x-slot:actions>
    </x-admin.page-header>

    @if (session('success'))
        <x-ui.alert variant="success" class="mb-gutter-md">
            {{ session('success') }}
        </x-ui.alert>
    @endif

    @if (session('error'))
        <x-ui.alert variant="error" class="mb-gutter-md">
            {{ session('error') }}
        </x-ui.alert>
    @endif

    @if (empty($createUrl))
        <x-ui.alert variant="info" class="mb-gutter-lg">
            {{ __('admin.modules.coming_soon') }}
        </x-ui.alert>
    @endif

    @if (! empty($filterAction))
        @php
            $dynamicFilters = $filters ?? [];
            $hasActiveFilter = request()->filled('q')
                || request()->filled('status')
                || request()->filled('sort')
                || request()->filled('direction')
                || collect($dynamicFilters)->contains(fn (array $f): bool => request()->filled($f['name']));
        @endphp

        <form method="GET" action="{{ $filterAction }}" class="mb-gutter-md rounded-sm border border-outline-variant bg-surface-low p-gutter-sm flex flex-wrap items-end gap-gutter-sm">
            @if (request()->filled('per_page'))
                <input type="hidden" name="per_page" value="{{ request('per_page') }}">
            @endif

            <div class="flex-1 min-w-[200px] flex flex-col gap-1">
                <label for="admin-list-search" class="text-xs font-medium text-on-surface-variant">{{ __('nav.search') }}</label>
                <input
                    id="admin-list-search"
                    type="search"
                    name="q"
                    value="{{ request('q') }}"
                    placeholder="{{ __('admin.actions.search_placeholder') }}"
                    class="w-full min-h-[40px] rounded-sm border border-outline-variant bg-surface px-gutter-md text-sm text-on-surface placeholder:text-on-surface-variant focus:border-primary focus:outline-none"
                >
            </div>

            @if (! empty($statusOptions))
                <div class="min-w-[140px] flex flex-col gap-1">
                    <label for="admin-list-status" class="text-xs font-medium text-on-surface-variant">{{ __('admin.modules.status') }}</label>
                    <select
                        id="admin-list-status"
                        name="status"
                        class="min-h-[40px] rounded-sm border border-outline-variant bg-surface px-gutter-sm text-sm text-on-surface focus:border-primary focus:outline-none"
                    >
                        <option value="">{{ __('admin.actions.all_statuses') }}</option>
                        @foreach ($statusOptions as $value => $label)
                            <option value="{{ $value }}" @selected(request('status') === $value)>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
            @endif

            @foreach ($dynamicFilters as $filter)
                @php
                    $filterId = 'admin-filter-'.$filter['name'];
                @endphp
                <div class="min-w-[150px] max-w-[220px] flex flex-col gap-1">
                    <label for="{{ $filterId }}" class="text-xs font-medium text-on-surface-variant">{{ $filter['label'] }}</label>
                    <select
                        id="{{ $filterId }}"
                        name="{{ $filter['name'] }}"
                        class="min-h-[40px] rounded-sm border border-outline-variant bg-surface px-gutter-sm text-sm text-on-surface focus:border-primary focus:outline-none"
                    >
                        <option value="">{{ __('admin.actions.all_items') }}</option>
                        @foreach ($filter['options'] as $optVal => $optLabel)
                            <option value="{{ $optVal }}" @selected((string) request($filter['name']) === (string) $optVal)>{{ $optLabel }}</option>
                        @endforeach
                    </select>
                </div>
            @endforeach

            @if (! empty($sortOptions))
                <div class="min-w-[140px] flex flex-col gap-1">
                    <label for="admin-list-sort" class="text-xs font-medium text-on-surface-variant">{{ __('admin.actions.sort_by') }}</label>
                    <select
                        id="admin-list-sort"
                        name="sort"
                        class="min-h-[40px] rounded-sm border border-outline-variant bg-surface px-gutter-sm text-sm text-on-surface focus:border-primary focus:outline-none"
                    >
                        @foreach ($sortOptions as $sortKey => $sortLabel)
                            <option value="{{ $sortKey }}" @selected(request('sort') === $sortKey)>{{ $sortLabel }}</option>
                        @endforeach
                    </select>
                </div>

                @if (! empty($directionOptions))
                    <div class="min-w-[120px] flex flex-col gap-1">
                        <label for="admin-list-direction" class="text-xs font-medium text-on-surface-variant">{{ __('admin.actions.sort_order_label') }}</label>
                        <select
                            id="admin-list-direction"
                            name="direction"
                            class="min-h-[40px] rounded-sm border border-outline-variant bg-surface px-gutter-sm text-sm text-on-surface focus:border-primary focus:outline-none"
                        >
                            @foreach ($directionOptions as $dirKey => $dirLabel)
                                <option value="{{ $dirKey }}" @selected(request('direction') === $dirKey)>{{ $dirLabel }}</option>
                            @endforeach
                        </select>
                    </div>
                @endif
            @endif

            <div class="flex items-center gap-gutter-xs">
                <x-ui.button type="submit" variant="secondary" icon="filter_list" class="min-h-[40px]">
                    {{ __('admin.actions.filter') }}
                </x-ui.button>

                @if ($hasActiveFilter)
                    <x-ui.button :href="$filterAction" variant="secondary" class="min-h-[40px]">
                        {{ __('admin.actions.reset') }}
                    </x-ui.button>
                @endif
            </div>
        </form>
    @endif

    @php
        $hasRowActions = ! empty($createUrl);
        $tableHeaders = $hasRowActions ? [...$headers, __('admin.dashboard.action')] : $headers;
    @endphp

    @if ($rows->isNotEmpty())
        <x-admin.data-table :headers="$tableHeaders">
            @foreach ($rows as $row)
                <tr class="hover:bg-surface-low">
                    <td class="px-gutter-md py-gutter-sm">
                        <div class="font-medium text-on-surface">
                            @if ($row['public_url'])
                                <a href="{{ $row['public_url'] }}" target="_blank" rel="noopener" class="text-primary hover:underline">
                                    {{ $row['primary'] }}
                                </a>
                            @else
                                {{ $row['primary'] }}
                            @endif
                        </div>
                        @if ($row['secondary'])
                            <div class="text-xs text-on-surface-variant">{{ $row['secondary'] }}</div>
                        @endif
                    </td>

                    @foreach ($row['cells'] as $cell)
                        <td class="px-gutter-md py-gutter-sm text-on-surface-variant">
                            {{ $cell }}
                        </td>
                    @endforeach

                    <td class="px-gutter-md py-gutter-sm">
                        <x-admin.status-badge :status="$row['status']" />
                    </td>

                    <td class="px-gutter-md py-gutter-sm text-xs text-on-surface-variant whitespace-nowrap">
                        {{ $row['updated'] }}
                    </td>

                    @if ($hasRowActions)
                        <td class="px-gutter-md py-gutter-sm whitespace-nowrap">
                            <div class="flex items-center gap-gutter-sm">
                                @if (! empty($row['edit_url']))
                                    <a
                                        href="{{ $row['edit_url'] }}"
                                        class="inline-flex items-center gap-1 px-gutter-sm py-1 rounded-sm border border-outline-variant bg-surface text-xs font-medium text-on-surface hover:border-primary hover:text-primary"
                                    >
                                        <span class="material-symbols-outlined text-[15px]" aria-hidden="true">edit</span>
                                        <span>{{ __('admin.actions.edit') }}</span>
                                    </a>
                                @endif

                                @if (! empty($row['delete_url']))
                                    <form method="POST" action="{{ $row['delete_url'] }}" data-confirm="{{ __('admin.actions.confirm_delete') }}">
                                        @csrf
                                        @method('DELETE')
                                        <button
                                            type="submit"
                                            class="inline-flex items-center gap-1 px-gutter-sm py-1 rounded-sm border border-error/30 bg-surface text-xs font-medium text-error hover:bg-error-container cursor-pointer"
                                        >
                                            <span class="material-symbols-outlined text-[15px]" aria-hidden="true">delete</span>
                                            <span>{{ __('admin.actions.delete') }}</span>
                                        </button>
                                    </form>
                                @endif
                            </div>
                        </td>
                    @endif
                </tr>
            @endforeach
        </x-admin.data-table>

        <div class="mt-gutter-lg">
            <x-ui.pagination :paginator="$records" :api-mode="true" />
        </div>
    @else
        <x-ui.empty-state />
    @endif
</x-admin-layout>
