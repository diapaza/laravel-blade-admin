@props([
    'type' => 'button',
    'variant' => 'primary',
    'size' => 'md',
])

@php
    $sizeClasses = match ($size) {
        'sm' => 'px-3.5 py-2 text-xs',
        'lg' => 'px-5 py-3 text-base',
        default => 'px-4 py-2.5 text-sm',
    };

    $variantClasses = match ($variant) {
        'outline' => 'border border-gray-300 bg-white text-gray-700 hover:bg-gray-50 dark:border-gray-700 dark:bg-gray-800 dark:text-gray-300 dark:hover:bg-white/[0.03]',
        'secondary' => 'bg-gray-100 text-gray-700 hover:bg-gray-200 dark:bg-white/5 dark:text-gray-300 dark:hover:bg-white/10',
        'ghost' => 'bg-transparent text-gray-600 hover:bg-gray-100 dark:text-gray-400 dark:hover:bg-white/5',
        'danger' => 'bg-error-500 text-white hover:bg-error-600 shadow-theme-xs',
        default => 'bg-brand-500 text-white hover:bg-brand-600 shadow-theme-xs',
    };
@endphp

<button
    type="{{ $type }}"
    {{ $attributes->merge([
        'class' => "inline-flex items-center justify-center gap-2 rounded-lg font-medium transition focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand-400 disabled:cursor-not-allowed disabled:opacity-50 {$sizeClasses} {$variantClasses}",
    ]) }}
>
    {{ $slot }}
</button>
