@props([
    'label' => null,
    'align' => 'center',
])

@if ($label || $slot->isNotEmpty())
    <div {{ $attributes->merge(['class' => 'flex items-center gap-3 my-4']) }}>
        @if ($align !== 'left')
            <div class="h-px flex-1 bg-gray-200 dark:bg-gray-800"></div>
        @endif
        <span class="text-xs font-medium text-gray-400 dark:text-gray-500">{{ $label ?? $slot }}</span>
        @if ($align !== 'right')
            <div class="h-px flex-1 bg-gray-200 dark:bg-gray-800"></div>
        @endif
    </div>
@else
    <hr {{ $attributes->merge(['class' => 'my-4 border-gray-200 dark:border-gray-800']) }} />
@endif
