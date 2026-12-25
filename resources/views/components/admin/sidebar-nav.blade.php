@php
    $menuGroups = config('gyanpath.admin_menu', []);
@endphp

<div class="flex flex-col gap-gutter-lg">
    @foreach ($menuGroups as $group)
        <div class="flex flex-col gap-gutter-xs">
            <h2 class="px-gutter-md text-xs font-medium uppercase tracking-wider text-on-surface-variant">
                {{ __($group['group']) }}
            </h2>

            <div class="flex flex-col ml-gutter-md border-l border-outline-variant">
                @foreach ($group['items'] as $item)
                    @php
                        $isActive = request()->routeIs($item['pattern']);
                    @endphp
                    <a
                        href="{{ route($item['route']) }}"
                        @if ($isActive) aria-current="page" @endif
                        class="min-h-[40px] flex items-center gap-gutter-sm px-gutter-md py-gutter-xs text-sm {{ $isActive ? '-ml-[2px] border-l-2 border-primary bg-surface-high font-semibold text-on-surface' : 'text-on-surface hover:bg-surface-high' }}"
                    >
                        <span class="material-symbols-outlined text-[18px] shrink-0 {{ $isActive ? 'text-primary' : 'text-on-surface-variant' }}" aria-hidden="true">{{ $item['icon'] }}</span>
                        <span class="truncate">{{ __($item['label']) }}</span>
                    </a>
                @endforeach
            </div>
        </div>
    @endforeach
</div>
