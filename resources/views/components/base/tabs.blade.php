@props([
    'tabs' => [],
    'default' => null,
    'variant' => 'underline',
    'orientation' => 'horizontal',
    'size' => 'md',
    'scrollable' => false,
])

@php
    $initial = $default ?? ($tabs[0]['value'] ?? '');
    $isVertical = $orientation === 'vertical';
    $buttonSize = $size === 'sm' ? 'px-2.5 py-1 text-xs' : 'px-3 py-2 text-sm';

    $navClass = match ($variant) {
        'pills' => 'inline-flex items-center gap-1 rounded-lg bg-gray-100 p-1 dark:bg-gray-800',
        'bordered' => 'flex gap-1 border-b border-gray-200 dark:border-gray-800',
        default => 'flex gap-6 border-b border-gray-200 dark:border-gray-800',
    };
@endphp

<div
    x-data="{ active: @js($initial) }"
    {{ $attributes->merge(['class' => $isVertical ? 'flex flex-col gap-6 sm:flex-row' : '']) }}
>
    <div class="{{ $isVertical ? 'shrink-0 sm:w-56' : '' }}">
        <nav
            role="tablist"
            aria-orientation="{{ $orientation }}"
            class="{{ $navClass }} {{ $isVertical ? 'flex-col items-stretch' : 'items-center' }} {{ $scrollable && ! $isVertical ? 'custom-scrollbar overflow-x-auto' : '' }}"
        >
            @foreach ($tabs as $tab)
                <button
                    type="button"
                    role="tab"
                    @if (! empty($tab['disabled'])) disabled @endif
                    :aria-selected="active === @js($tab['value'])"
                    @click="active = @js($tab['value'])"
                    class="{{ $buttonSize }} inline-flex items-center gap-2 whitespace-nowrap font-medium transition-colors disabled:cursor-not-allowed disabled:opacity-50 {{ $isVertical ? 'w-full' : '' }}"
                    :class="active === @js($tab['value'])
                        ? @js(match ($variant) {
                            'pills' => 'bg-white text-gray-900 shadow-theme-xs dark:bg-gray-900 dark:text-white',
                            default => 'border-brand-500 text-brand-600 dark:border-brand-400 dark:text-brand-400',
                        })
                        : @js(match ($variant) {
                            'pills' => 'text-gray-500 hover:text-gray-700 dark:text-gray-400 dark:hover:text-gray-200',
                            default => 'border-transparent text-gray-500 hover:text-gray-700 dark:text-gray-400 dark:hover:text-gray-200',
                        })"
                    @if ($variant !== 'pills') style="border-bottom-width: 2px;" @endif
                >
                    @if (! empty($tab['icon']))
                        <x-dynamic-component :component="'lucide-' . $tab['icon']" class="h-4 w-4 shrink-0" />
                    @endif
                    <span>{{ $tab['label'] }}</span>
                    @if (! empty($tab['badge']))
                        <span class="ml-1 inline-flex h-5 min-w-5 items-center justify-center rounded-full bg-brand-50 px-1.5 text-[11px] font-semibold text-brand-600 dark:bg-brand-500/20 dark:text-brand-400">
                            {{ $tab['badge'] }}
                        </span>
                    @endif
                </button>
            @endforeach
        </nav>
    </div>

    <div class="{{ $isVertical ? 'min-w-0 flex-1' : 'pt-4' }}" role="tabpanel">
        {{ $slot }}
    </div>
</div>
