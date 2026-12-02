@props([
    'value' => null,
    'size' => 56,
    'strokeWidth' => 5,
    'color' => 'brand',
    'label' => null,
])

@php
    $radius = ($size - $strokeWidth) / 2;
    $circumference = 2 * pi() * $radius;
    $indeterminate = $value === null;
    $pct = $indeterminate ? 25 : max(0, min(100, (float) $value));
    $offset = $circumference - ($pct / 100) * $circumference;

    $strokeClass = match ($color) {
        'success' => 'text-success-500',
        'warning' => 'text-warning-500',
        'error' => 'text-error-500',
        'info' => 'text-blue-light-500',
        default => 'text-brand-500',
    };
@endphp

<div {{ $attributes->merge(['class' => 'inline-flex flex-col items-center gap-1.5']) }}>
    <div class="relative inline-flex items-center justify-center" style="width: {{ $size }}px; height: {{ $size }}px;">
        <svg class="{{ $indeterminate ? 'animate-spin' : '-rotate-90' }}" width="{{ $size }}" height="{{ $size }}" viewBox="0 0 {{ $size }} {{ $size }}">
            <circle
                cx="{{ $size / 2 }}"
                cy="{{ $size / 2 }}"
                r="{{ $radius }}"
                fill="none"
                stroke="currentColor"
                stroke-width="{{ $strokeWidth }}"
                class="text-gray-200 dark:text-gray-800"
            />
            <circle
                cx="{{ $size / 2 }}"
                cy="{{ $size / 2 }}"
                r="{{ $radius }}"
                fill="none"
                stroke="currentColor"
                stroke-width="{{ $strokeWidth }}"
                stroke-linecap="round"
                stroke-dasharray="{{ $circumference }}"
                stroke-dashoffset="{{ $offset }}"
                class="transition-all duration-300 {{ $strokeClass }}"
            />
        </svg>
        @if (! $indeterminate)
            <span class="absolute text-xs font-semibold text-gray-800 dark:text-white/90">{{ round($pct) }}%</span>
        @endif
    </div>
    @if ($label)
        <span class="text-xs text-gray-500 dark:text-gray-400">{{ $label }}</span>
    @endif
</div>
