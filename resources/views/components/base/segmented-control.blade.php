@props([
    'options' => [],
    'selected' => null,
    'size' => 'md',
])

@php
    $firstValue = $selected ?? ($options[0]['value'] ?? '');
    $btnSize = $size === 'sm' ? 'px-2.5 py-1 text-xs' : 'px-3.5 py-1.5 text-sm';
@endphp

<div
    x-data="{ active: @js($firstValue) }"
    {{ $attributes->merge(['class' => 'inline-flex items-center rounded-lg bg-gray-100 p-1 dark:bg-gray-800']) }}
    role="tablist"
>
    @foreach ($options as $opt)
        <button
            type="button"
            @click="active = @js($opt['value']); $dispatch('segment-change', @js($opt['value']))"
            class="inline-flex items-center gap-1.5 rounded-md font-medium transition-all {{ $btnSize }}"
            :class="active === @js($opt['value'])
                ? 'bg-white text-gray-900 shadow-theme-xs dark:bg-gray-900 dark:text-white'
                : 'text-gray-500 hover:text-gray-700 dark:text-gray-400 dark:hover:text-gray-200'"
        >
            @if (!empty($opt['icon']))
                <x-dynamic-component :component="'lucide-' . $opt['icon']" class="h-3.5 w-3.5" />
            @endif
            <span>{{ $opt['label'] }}</span>
        </button>
    @endforeach
</div>
