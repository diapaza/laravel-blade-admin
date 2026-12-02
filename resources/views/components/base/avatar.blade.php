@props([
    'src' => null,
    'initials' => null,
    'alt' => 'User Avatar',
    'size' => 'medium',
    'status' => 'none',
])

@php
    $sizeClasses = match ($size) {
        'xs', 'xsmall' => 'h-6 w-6 max-w-6 text-[10px]',
        'sm', 'small' => 'h-8 w-8 max-w-8 text-xs',
        'lg', 'large' => 'h-12 w-12 max-w-12 text-sm',
        'xl', 'xlarge' => 'h-14 w-14 max-w-14 text-base',
        '2xl', 'xxlarge' => 'h-16 w-16 max-w-16 text-lg',
        default => 'h-10 w-10 max-w-10 text-xs',
    };

    $dotSize = match ($size) {
        'xs', 'xsmall' => 'h-1.5 w-1.5',
        'sm', 'small' => 'h-2 w-2',
        'lg', 'large' => 'h-3 w-3',
        'xl', 'xlarge' => 'h-3.5 w-3.5',
        '2xl', 'xxlarge' => 'h-4 w-4',
        default => 'h-2.5 w-2.5',
    };

    $dotColor = match ($status) {
        'online' => 'bg-success-500',
        'offline' => 'bg-error-400',
        'busy' => 'bg-warning-500',
        default => '',
    };
@endphp

<div {{ $attributes->merge(['class' => "relative shrink-0 rounded-full {$sizeClasses}"]) }}>
    @if ($src)
        <img src="{{ $src }}" alt="{{ $alt }}" class="h-full w-full rounded-full object-cover" />
    @else
        <div class="flex h-full w-full items-center justify-center rounded-full bg-brand-100 font-semibold text-brand-700 dark:bg-brand-500/20 dark:text-brand-300">
            {{ $initials ?? strtoupper(substr($alt, 0, 2)) }}
        </div>
    @endif

    @if ($status !== 'none')
        <span class="absolute bottom-0 right-0 rounded-full border-[1.5px] border-white dark:border-gray-900 {{ $dotSize }} {{ $dotColor }}"></span>
    @endif
</div>
