@props(['items' => []])

@if (! empty($items))
    <nav aria-label="Breadcrumb" class="mb-gutter-md text-xs sm:text-sm text-on-surface-variant">
        <ol class="flex flex-wrap items-center gap-gutter-xs">
            <li>
                <a href="{{ route('home') }}" class="hover:text-primary">{{ __('nav.home') }}</a>
            </li>
            @foreach ($items as $item)
                <li aria-hidden="true" class="text-on-surface-variant">&rsaquo;</li>
                <li>
                    @if (! empty($item['url']) && ! $loop->last)
                        <a href="{{ $item['url'] }}" class="hover:text-primary">{{ $item['label'] }}</a>
                    @else
                        <span class="font-semibold text-on-surface" aria-current="page">{{ $item['label'] }}</span>
                    @endif
                </li>
            @endforeach
        </ol>
    </nav>
@endif
