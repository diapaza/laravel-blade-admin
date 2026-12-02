@props([
    'size' => 'md',
    'color' => 'brand',
])

@php
    $sizes = match ($size) {
        'sm' => 'h-4 w-4 border-2',
        'lg' => 'h-8 w-8 border-[3px]',
        'xl' => 'h-12 w-12 border-4',
        default => 'h-6 w-6 border-2',
    };
    $colors = match ($color) {
        'white' => 'border-white/30 border-t-white',
        'success' => 'border-success-500/20 border-t-success-500',
        'error' => 'border-error-500/20 border-t-error-500',
        'gray' => 'border-gray-300 border-t-gray-600 dark:border-gray-700 dark:border-t-gray-300',
        default => 'border-brand-500/20 border-t-brand-500',
    };
@endphp

<span {{ $attributes->merge(['class' => "inline-block animate-spin rounded-full {$sizes} {$colors}"]) }} role="status" aria-label="Loading"></span>
