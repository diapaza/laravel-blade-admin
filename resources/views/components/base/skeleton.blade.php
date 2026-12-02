@props([
    'height' => '16px',
    'width' => '100%',
])

<div
    {{ $attributes->merge(['class' => 'animate-pulse rounded-md bg-gray-200 dark:bg-gray-800']) }}
    style="height: {{ $height }}; width: {{ $width }};"
></div>
