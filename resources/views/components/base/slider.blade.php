@props([
    'label' => null,
    'value' => 50,
    'min' => 0,
    'max' => 100,
    'step' => 1,
    'unit' => '',
])

<div x-data="{ val: {{ $value }} }" class="w-full space-y-2">
    <div class="flex items-center justify-between gap-2">
        @if ($label)
            <span class="text-sm font-medium text-gray-700 dark:text-gray-300">{{ $label }}</span>
        @endif
        <span class="rounded-md bg-brand-50 px-2 py-0.5 text-xs font-semibold text-brand-600 dark:bg-brand-500/15 dark:text-brand-400">
            <span x-text="val"></span>{{ $unit }}
        </span>
    </div>
    <input
        type="range"
        x-model="val"
        min="{{ $min }}"
        max="{{ $max }}"
        step="{{ $step }}"
        {{ $attributes->merge(['class' => 'h-2 w-full cursor-pointer appearance-none rounded-full bg-gray-200 accent-brand-500 dark:bg-gray-800']) }}
    />
    <div class="flex justify-between text-xs text-gray-400">
        <span>{{ $min }}{{ $unit }}</span>
        <span>{{ $max }}{{ $unit }}</span>
    </div>
</div>
