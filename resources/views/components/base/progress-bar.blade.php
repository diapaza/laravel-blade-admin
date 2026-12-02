@props([
    'value' => 0,
    'color' => 'primary',
    'size' => 'md',
    'showLabel' => false,
])

@php
    $pct = max(0, min(100, (int) $value));
    $height = match ($size) {
        'sm' => 'h-1.5',
        'lg' => 'h-3.5',
        default => 'h-2.5',
    };
    $barColor = match ($color) {
        'success' => 'bg-success-500',
        'warning' => 'bg-warning-500',
        'error' => 'bg-error-500',
        default => 'bg-brand-500',
    };
@endphp

<div {{ $attributes->merge(['class' => 'w-full']) }}>
    @if ($showLabel)
        <div class="mb-1 flex justify-between text-xs text-gray-600 dark:text-gray-400">
            <span>{{ $slot }}</span>
            <span class="font-semibold">{{ $pct }}%</span>
        </div>
    @endif
    <div class="w-full overflow-hidden rounded-full bg-gray-200 dark:bg-gray-800 {{ $height }}">
        <div class="h-full rounded-full transition-all duration-300 {{ $barColor }}" style="width: {{ $pct }}%"></div>
    </div>
</div>
