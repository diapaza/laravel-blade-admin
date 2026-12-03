@props([
    'label' => null,
    'value' => 50,
    'min' => 0,
    'max' => 100,
    'step' => 1,
    'unit' => '',
])

<div
    x-data="{
        val: {{ $value }},
        get percent() {
            const range = {{ $max }} - {{ $min }};
            if (range <= 0) return 0;
            return Math.min(100, Math.max(0, ((this.val - {{ $min }}) / range) * 100));
        },
    }"
    x-modelable="val"
    {{ $attributes->whereStartsWith('x-model') }}
    class="w-full space-y-2"
>
    <div class="flex items-center justify-between gap-2">
        @if ($label)
            <span class="text-sm font-medium text-gray-700 dark:text-gray-300">{{ $label }}</span>
        @endif
        <span class="rounded-md bg-brand-50 px-2 py-0.5 text-xs font-semibold text-brand-600 dark:bg-brand-500/15 dark:text-brand-400">
            <span x-text="val"></span>{{ $unit }}
        </span>
    </div>

    <div class="relative flex h-4 w-full items-center">
        <div class="absolute inset-x-0 h-2 rounded-full bg-gray-200 dark:bg-gray-800"></div>
        <div class="absolute left-0 h-2 rounded-full bg-brand-500" :style="`width: ${percent}%`"></div>
        <input
            type="range"
            x-model.number="val"
            min="{{ $min }}"
            max="{{ $max }}"
            step="{{ $step }}"
            {{ $attributes->whereDoesntStartWith('x-model')->merge([
                'class' => 'relative z-10 h-4 w-full cursor-pointer appearance-none bg-transparent focus-visible:outline-hidden [&::-webkit-slider-runnable-track]:bg-transparent [&::-webkit-slider-thumb]:-mt-1 [&::-webkit-slider-thumb]:h-4 [&::-webkit-slider-thumb]:w-4 [&::-webkit-slider-thumb]:appearance-none [&::-webkit-slider-thumb]:rounded-full [&::-webkit-slider-thumb]:bg-brand-500 [&::-webkit-slider-thumb]:shadow-[0_0_0_4px_rgba(70,95,255,0.15)] [&::-moz-range-track]:bg-transparent [&::-moz-range-thumb]:h-4 [&::-moz-range-thumb]:w-4 [&::-moz-range-thumb]:rounded-full [&::-moz-range-thumb]:border-0 [&::-moz-range-thumb]:bg-brand-500',
            ]) }}
        />
    </div>

    <div class="flex justify-between text-xs text-gray-400">
        <span>{{ $min }}{{ $unit }}</span>
        <span>{{ $max }}{{ $unit }}</span>
    </div>
</div>
