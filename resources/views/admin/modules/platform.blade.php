<x-admin-layout :title="$title">
    <x-admin.page-header :title="$title" :subtitle="$subtitle">
        <x-slot:actions>
            <x-ui.button :href="route('admin.dashboard')" variant="secondary" icon="arrow_back">
                {{ __('admin.modules.back_to_dashboard') }}
            </x-ui.button>
        </x-slot:actions>
    </x-admin.page-header>

    @if (! empty($cards))
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-gutter-md mb-gutter-lg">
            @foreach ($cards as $card)
                <x-admin.stat-card
                    :label="$card['label']"
                    :value="$card['value']"
                    :icon="$card['icon']"
                    :meta="$card['meta'] ?? null"
                />
            @endforeach
        </div>
    @endif

    @if ($emptyMessage)
        <x-ui.empty-state :message="$emptyMessage" icon="perm_media" class="mb-gutter-lg" />
    @endif

    @if (! empty($details))
        <x-admin.data-table :headers="[__('admin.dashboard.module'), __('admin.modules.description')]">
            @foreach ($details as $detail)
                <tr>
                    <td class="px-gutter-md py-gutter-sm font-medium text-on-surface">{{ $detail['label'] }}</td>
                    <td class="px-gutter-md py-gutter-sm font-mono text-xs text-on-surface-variant">{{ $detail['value'] }}</td>
                </tr>
            @endforeach
        </x-admin.data-table>
    @endif
</x-admin-layout>
