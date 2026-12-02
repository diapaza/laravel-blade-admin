@props([
    'direction' => 'up',
    'percentage' => '',
    'color' => null,
])

@php
    $tone = $color ?? ($direction === 'up' ? 'green' : 'red');
    $classes = $tone === 'green'
        ? 'bg-success-50 text-success-600 dark:bg-success-500/15 dark:text-success-500'
        : 'bg-error-50 text-error-600 dark:bg-error-500/15 dark:text-error-500';
@endphp

<span {{ $attributes->merge(['class' => "inline-flex items-center gap-1 rounded-full px-2 py-0.5 text-sm font-medium {$classes}"]) }}>
    @if ($direction === 'up')
        <x-lucide-arrow-up class="h-3 w-3" stroke-width="2.5" />
    @else
        <x-lucide-arrow-down class="h-3 w-3" stroke-width="2.5" />
    @endif
    {{ $percentage }}
</span>
