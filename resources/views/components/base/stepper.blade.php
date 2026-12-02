@props([
    'steps' => [],
    'default' => null,
    'orientation' => 'horizontal',
])

@php
    $initial = $default ?? ($steps[0]['value'] ?? '');
    $isVertical = $orientation === 'vertical';
@endphp

<div
    x-data="{ active: @js($initial) }"
    {{ $attributes->merge(['class' => $isVertical ? 'flex flex-col gap-6 sm:flex-row' : 'space-y-5']) }}
>
    <div class="{{ $isVertical ? 'shrink-0 sm:w-56' : '' }}">
        <div class="{{ $isVertical ? 'flex flex-col gap-2' : 'flex items-center gap-2' }}">
            @foreach ($steps as $index => $step)
                <button
                    type="button"
                    @click="active = @js($step['value'])"
                    class="flex items-center gap-3 rounded-xl px-2.5 py-2 text-left transition-colors {{ $isVertical ? 'w-full' : 'flex-1' }}"
                    :class="active === @js($step['value']) ? 'bg-brand-50/70 dark:bg-brand-500/10' : 'hover:bg-gray-50 dark:hover:bg-white/[0.03]'"
                >
                    <span
                        class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full border text-xs font-semibold"
                        :class="active === @js($step['value'])
                            ? 'border-brand-500 bg-brand-50 text-brand-600 dark:bg-brand-500/15 dark:text-brand-400'
                            : 'border-gray-300 text-gray-500 dark:border-gray-700 dark:text-gray-400'"
                    >
                        @if (! empty($step['icon']))
                            <x-dynamic-component :component="'lucide-' . $step['icon']" class="h-4 w-4" />
                        @else
                            {{ $index + 1 }}
                        @endif
                    </span>
                    <span class="min-w-0">
                        <span class="block text-sm font-medium" :class="active === @js($step['value']) ? 'text-brand-600 dark:text-brand-400' : 'text-gray-800 dark:text-white/90'">{{ $step['title'] }}</span>
                        @if (! empty($step['subtitle']))
                            <span class="block text-xs text-gray-500 dark:text-gray-400">{{ $step['subtitle'] }}</span>
                        @endif
                    </span>
                </button>

                @if (! $loop->last && ! $isVertical)
                    <span class="hidden h-0.5 flex-1 bg-gray-200 dark:bg-gray-800 sm:block"></span>
                @endif
            @endforeach
        </div>
    </div>

    <div class="{{ $isVertical ? 'min-w-0 flex-1' : '' }}">
        {{ $slot }}
    </div>
</div>
