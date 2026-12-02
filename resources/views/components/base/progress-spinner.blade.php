@props([
    'value' => null,
    'mode' => null,
    'size' => 'md',
    'strokeWidth' => 4,
    'color' => 'primary',
    'label' => null,
    'showValue' => true,
])

@php
    $resolvedMode = $mode ?? ($value === null ? 'indeterminate' : 'determinate');
    $pct = $resolvedMode === 'indeterminate' ? 0 : max(0, min(100, (float) $value));

    $dimensions = is_numeric($size)
        ? ['px' => (int) $size, 'text' => 'text-xs']
        : match ($size) {
            'sm' => ['px' => 28, 'text' => 'text-[9px]'],
            'lg' => ['px' => 64, 'text' => 'text-xs'],
            'xl' => ['px' => 80, 'text' => 'text-sm'],
            default => ['px' => 44, 'text' => 'text-[11px]'],
        };

    $sizePx = $dimensions['px'];
    $radius = 24 - ((float) $strokeWidth / 2) - 1;
    $circumference = 2 * pi() * $radius;
    $offset = $circumference * (1 - ($pct / 100));

    $strokeClass = match ($color) {
        'brand' => 'stroke-brand-500',
        'success' => 'stroke-success-500',
        'warning' => 'stroke-warning-500',
        'error' => 'stroke-error-500',
        'info' => 'stroke-blue-light-500',
        default => 'stroke-brand-500',
    };
@endphp

<div
    {{ $attributes->merge(['class' => 'inline-flex flex-col items-center justify-center gap-1.5']) }}
    role="progressbar"
    aria-valuemin="0"
    aria-valuemax="100"
    @if ($resolvedMode === 'determinate') aria-valuenow="{{ (int) round($pct) }}" @endif
    aria-label="{{ $label ?: 'Loading' }}"
>
    <div class="relative inline-flex items-center justify-center" style="width: {{ $sizePx }}px; height: {{ $sizePx }}px;">
        <svg
            class="h-full w-full -rotate-90 {{ $resolvedMode === 'indeterminate' ? 'spinner-rotate' : '' }}"
            viewBox="0 0 48 48"
            fill="none"
        >
            <circle
                cx="24"
                cy="24"
                r="{{ $radius }}"
                stroke-width="{{ $strokeWidth }}"
                class="stroke-gray-200 dark:stroke-gray-800"
            />
            <circle
                cx="24"
                cy="24"
                r="{{ $radius }}"
                fill="none"
                stroke-width="{{ $strokeWidth }}"
                stroke-linecap="round"
                stroke-dasharray="{{ $circumference }}"
                @if ($resolvedMode === 'determinate') stroke-dashoffset="{{ $offset }}" @endif
                class="{{ $strokeClass }} {{ $resolvedMode === 'indeterminate' ? 'spinner-dash' : 'transition-[stroke-dashoffset] duration-300 ease-out' }}"
            />
        </svg>

        @if ($resolvedMode === 'determinate' && $showValue)
            <span class="absolute font-semibold text-gray-800 dark:text-white/90 {{ $dimensions['text'] }}">
                {{ (int) round($pct) }}%
            </span>
        @endif
    </div>

    @if ($label)
        <span class="text-theme-xs font-medium text-gray-500 dark:text-gray-400">{{ $label }}</span>
    @endif
</div>
