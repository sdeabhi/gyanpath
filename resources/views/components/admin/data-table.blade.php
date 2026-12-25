@props(['headers' => []])

<div {{ $attributes->merge(['class' => 'w-full overflow-x-auto rounded-sm border border-outline-variant bg-surface']) }}>
    <table class="w-full text-left border-collapse">
        @if (! empty($headers))
            <thead class="bg-surface-container border-b border-outline-variant">
                <tr>
                    @foreach ($headers as $header)
                        <th scope="col" class="px-gutter-md py-gutter-sm text-xs font-semibold uppercase tracking-wider text-on-surface-variant whitespace-nowrap">
                            {{ $header }}
                        </th>
                    @endforeach
                </tr>
            </thead>
        @endif

        <tbody class="divide-y divide-outline-variant text-sm text-on-surface">
            {{ $slot }}
        </tbody>
    </table>
</div>
