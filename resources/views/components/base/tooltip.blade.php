@props(['text', 'position' => 'top'])

@php
    $pos = match ($position) {
        'bottom' => 'top-full left-1/2 mt-2 -translate-x-1/2',
        'left' => 'right-full top-1/2 mr-2 -translate-y-1/2',
        'right' => 'left-full top-1/2 ml-2 -translate-y-1/2',
        default => 'bottom-full left-1/2 mb-2 -translate-x-1/2',
    };
@endphp

<span class="group relative inline-flex items-center">
    {{ $slot }}
    <span role="tooltip" class="pointer-events-none invisible absolute z-50 whitespace-nowrap rounded-lg bg-gray-900 px-2.5 py-1.5 text-xs font-medium text-white opacity-0 shadow-theme-md transition-all duration-150 group-hover:visible group-hover:opacity-100 dark:bg-gray-800 {{ $pos }}">
        {{ $text }}
    </span>
</span>
