@props([
    'height' => 'h-5',
])

<span {{ $attributes->merge(['class' => "inline-block w-px shrink-0 bg-gray-200 dark:bg-gray-800 {$height}"]) }} aria-hidden="true"></span>
