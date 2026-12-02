@props(['size' => 'md'])

@php
    $sizeClass = match ($size) {
        'sm' => 'h-8 w-8',
        'lg' => 'h-10 w-10',
        default => 'h-9 w-9',
    };
@endphp

<button
    type="button"
    {{ $attributes->merge(['class' => "flex {$sizeClass} shrink-0 items-center justify-center rounded-full text-gray-400 transition-colors hover:bg-gray-100 hover:text-gray-700 dark:hover:bg-white/10 dark:hover:text-white"]) }}
>
    <x-lucide-x class="h-5 w-5" />
</button>
