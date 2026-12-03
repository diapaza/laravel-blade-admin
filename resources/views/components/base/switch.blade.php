@props([
    'label' => null,
    'description' => null,
    'checked' => false,
    'size' => 'md',
    'variant' => 'default',
    'rounded' => 'full',
    'color' => 'primary',
    'disabled' => false,
])

@php
    $trackSize = $variant === 'soft'
        ? match ($size) { 'sm' => 'h-6 w-11', 'lg' => 'h-10 w-18', default => 'h-8 w-14' }
        : match ($size) { 'sm' => 'h-5 w-9', 'lg' => 'h-7 w-13', default => 'h-6 w-11' };

    $thumbSize = $variant === 'soft'
        ? match ($size) { 'sm' => 'h-4 w-4', 'lg' => 'h-8 w-8', default => 'h-6 w-6' }
        : match ($size) { 'sm' => 'h-4 w-4', 'lg' => 'h-6 w-6', default => 'h-5 w-5' };

    $thumbOn = $variant === 'soft'
        ? match ($size) { 'sm' => 'translate-x-6', 'lg' => 'translate-x-9', default => 'translate-x-7' }
        : match ($size) { 'sm' => 'translate-x-[18px]', 'lg' => 'translate-x-[26px]', default => 'translate-x-[22px]' };

    $roundedClass = $rounded === 'lg'
        ? match ($size) { 'sm' => 'rounded-lg', 'lg' => 'rounded-2xl', default => 'rounded-[10px]' }
        : 'rounded-full';

    $activeBg = match ($color) {
        'success' => 'bg-success-500',
        'warning' => 'bg-warning-500',
        'error' => 'bg-error-500',
        default => 'bg-brand-500',
    };
@endphp

<label
    x-data="{ on: @js((bool) $checked) }"
    x-modelable="on"
    {{ $attributes->whereStartsWith('x-model') }}
    class="inline-flex items-center gap-3 select-none {{ $disabled ? 'cursor-not-allowed opacity-60' : 'cursor-pointer' }}"
>
    <input type="checkbox" class="sr-only" x-model="on" {{ $disabled ? 'disabled' : '' }} {{ $attributes->whereDoesntStartWith('x-model') }} />
    <span
        role="switch"
        :aria-checked="on"
        :class="on ? '{{ $activeBg }}' : '{{ $variant === 'soft' ? 'bg-slate-300/90 dark:bg-slate-700' : 'bg-gray-200 dark:bg-gray-700' }}'"
        class="relative inline-flex shrink-0 items-center transition-colors duration-200 {{ $roundedClass }} {{ $trackSize }}"
    >
        <span
            :class="on ? '{{ $thumbOn }} bg-white' : '{{ $variant === 'soft' ? 'translate-x-1 bg-slate-600 dark:bg-slate-300' : 'translate-x-0.5 bg-white' }}'"
            class="inline-block transform rounded-full shadow-theme-xs transition-all duration-200 {{ $thumbSize }}"
        ></span>
    </span>
    @if ($label || $description)
        <span class="flex flex-col">
            @if ($label)
                <span class="text-sm font-medium text-gray-800 dark:text-white/90">{{ $label }}</span>
            @endif
            @if ($description)
                <span class="text-xs text-gray-500 dark:text-gray-400">{{ $description }}</span>
            @endif
        </span>
    @endif
</label>
