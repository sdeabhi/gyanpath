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
        <form method="GET" action="{{ $filterAction }}" class="mb-gutter-md flex flex-col sm:flex-row items-stretch sm:items-center gap-gutter-sm">
            <label for="admin-list-search" class="sr-only">{{ __('admin.actions.search_placeholder') }}</label>
            <input
                id="admin-list-search"
                type="search"
                name="q"
                value="{{ request('q') }}"
                placeholder="{{ __('admin.actions.search_placeholder') }}"
                class="flex-1 min-h-[42px] rounded-sm border border-outline-variant bg-surface px-gutter-md text-sm text-on-surface placeholder:text-on-surface-variant focus:border-primary focus:outline-none"
            >

            @if (! empty($statusOptions))
                <label for="admin-list-status" class="sr-only">{{ __('admin.modules.status') }}</label>
                <select
                    id="admin-list-status"
                    name="status"
                    class="min-h-[42px] rounded-sm border border-outline-variant bg-surface px-gutter-md text-sm text-on-surface focus:border-primary focus:outline-none"
                >
                    <option value="">{{ __('admin.actions.all_statuses') }}</option>
                    @foreach ($statusOptions as $value => $label)
                        <option value="{{ $value }}" @selected(request('status') === $value)>{{ $label }}</option>
                    @endforeach
                </select>
            @endif

            <x-ui.button type="submit" variant="secondary" icon="filter_list">
                {{ __('admin.actions.filter') }}
            </x-ui.button>

            @if (request()->filled('q') || request()->filled('status'))
                <x-ui.button :href="$filterAction" variant="secondary">
                    {{ __('admin.actions.reset') }}
                </x-ui.button>
            @endif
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
