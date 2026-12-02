@props([
    'value' => 0,
    'max' => 100,
    'mode' => 'determinate',
    'color' => 'primary',
    'size' => 'md',
    'showValue' => false,
    'showLabel' => null,
    'labelPosition' => 'outside',
    'label' => null,
    'striped' => false,
])

@php
    $maxValue = max(1, (int) $max);
    $clamped = max(0, min((int) $value, $maxValue));
    $percentage = (int) round(($clamped / $maxValue) * 100);

    $tone = match ($color) {
        'brand' => 'primary',
        'info' => 'info',
        'success' => 'success',
        'warning' => 'warning',
        'error' => 'error',
        default => 'primary',
    };

    $barColor = match ($tone) {
        'success' => 'bg-success-500',
        'warning' => 'bg-warning-500',
        'error' => 'bg-error-500',
        'info' => 'bg-blue-light-500',
        default => 'bg-brand-500',
    };

    $height = match ($size) {
        'sm' => 'h-1.5',
        'lg' => 'h-5',
        default => 'h-2.5',
    };

    $visibleValue = $showLabel ?? $showValue;
    $labelText = $label ?? trim((string) $slot);
@endphp

<div {{ $attributes->merge(['class' => 'w-full']) }}>
    @if ($labelPosition === 'top' && ($labelText !== '' || $visibleValue))
        <div class="mb-1.5 flex items-center justify-between text-theme-sm">
            <span class="font-medium text-gray-700 dark:text-gray-300">{{ $labelText }}</span>
            @if ($visibleValue)
                <span class="font-medium text-gray-500 dark:text-gray-400">{{ $percentage }}%</span>
            @endif
        </div>
    @endif

    <div class="flex items-center gap-3">
        <div
            class="relative w-full flex-1 overflow-hidden rounded-full bg-gray-100 dark:bg-gray-800 {{ $height }}"
            role="progressbar"
            aria-valuemin="0"
            aria-valuemax="{{ $maxValue }}"
            @if ($mode === 'determinate') aria-valuenow="{{ $clamped }}" @endif
        >
            @if ($mode === 'determinate')
                <div
                    class="flex h-full items-center justify-center rounded-full transition-all duration-300 ease-out {{ $barColor }} {{ $striped ? 'progress-striped' : '' }}"
                    style="width: {{ $percentage }}%"
                >
                    @if ($visibleValue && $labelPosition === 'inside' && $size === 'lg' && $percentage >= 12)
                        <span class="px-2 text-[11px] font-semibold leading-none text-white">{{ $percentage }}%</span>
                    @endif
                </div>
            @else
                <div class="progress-indeterminate h-full w-2/5 rounded-full {{ $barColor }}"></div>
            @endif
        </div>

        @if ($visibleValue && $labelPosition === 'outside' && $mode === 'determinate')
            <span class="w-10 shrink-0 text-right text-theme-xs font-medium text-gray-600 dark:text-gray-400">{{ $percentage }}%</span>
        @endif
    </div>

    @if ($labelPosition === 'top' && $labelText === '' && $slot->isNotEmpty())
        <div class="mt-1">{{ $slot }}</div>
    @endif
</div>
