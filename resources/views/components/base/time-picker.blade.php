@props([
    'value' => '',
    'placeholder' => 'Select time',
    'name' => null,
    'state' => 'default',
])

@php
    $border = match ($state) {
        'error' => 'border-error-500 focus-within:border-error-300 focus-within:ring-error-500/10',
        'success' => 'border-success-500 focus-within:border-success-300 focus-within:ring-success-500/10',
        default => 'border-gray-300 focus-within:border-brand-300 focus-within:ring-brand-500/10 dark:border-gray-700',
    };
@endphp

<div
    x-data="{
        val: @js($value ?: ''),
        get label() {
            if (!this.val) return '';
            const [hours, minutes] = this.val.split(':');
            const hour = Number(hours);
            const suffix = hour >= 12 ? 'PM' : 'AM';
            const display = ((hour + 11) % 12) + 1;
            return `${display}:${minutes} ${suffix}`;
        },
    }"
    {{ $attributes->merge(['class' => 'relative w-full']) }}
>
    <div class="relative flex h-11 w-full items-center rounded-lg border bg-transparent px-4 text-sm shadow-theme-xs focus-within:ring-3 dark:bg-gray-900 {{ $border }}">
        <span
            x-text="label || @js($placeholder)"
            :class="val ? 'text-gray-800 dark:text-white/90' : 'text-gray-400 dark:text-gray-500'"
            class="min-w-0 flex-1 truncate"
        ></span>
        <x-lucide-clock class="pointer-events-none ml-2 h-4 w-4 shrink-0 text-gray-500 dark:text-gray-400" />
    </div>

    <input
        x-ref="native"
        x-model="val"
        type="time"
        @if ($name) name="{{ $name }}" @endif
        aria-label="{{ $placeholder }}"
        class="absolute inset-0 h-full w-full cursor-pointer opacity-0"
    />
</div>
