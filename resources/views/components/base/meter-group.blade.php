@props([
    'items' => [],
    'max' => 100,
    'size' => 'md',
    'showLegend' => true,
])

@php
    $heightClass = match ($size) {
        'sm' => 'h-2',
        'lg' => 'h-4',
        default => 'h-3',
    };
@endphp

<div {{ $attributes->merge(['class' => 'space-y-3']) }}>
    <div class="flex w-full overflow-hidden rounded-full bg-gray-100 dark:bg-gray-800 {{ $heightClass }}">
        @foreach ($items as $item)
            @php
                $pct = $max > 0 ? min(100, ($item['value'] / $max) * 100) : 0;
            @endphp
            <div
                class="h-full transition-all duration-300 first:rounded-l-full last:rounded-r-full"
                style="width: {{ $pct }}%; background-color: {{ $item['color'] ?? '#465fff' }};"
                title="{{ $item['label'] }}: {{ $item['value'] }}{{ $item['unit'] ?? '%' }}"
            ></div>
        @endforeach
    </div>

    @if ($showLegend)
        <div class="flex flex-wrap items-center gap-x-5 gap-y-2 text-xs">
            @foreach ($items as $item)
                <div class="flex items-center gap-2">
                    <span class="h-2.5 w-2.5 shrink-0 rounded-full" style="background-color: {{ $item['color'] ?? '#465fff' }};"></span>
                    <span class="text-gray-600 dark:text-gray-400">{{ $item['label'] }}</span>
                    <span class="font-semibold text-gray-900 dark:text-white">
                        {{ $item['value'] }}{{ $item['unit'] ?? '%' }}
                    </span>
                </div>
            @endforeach
        </div>
    @endif
</div>
