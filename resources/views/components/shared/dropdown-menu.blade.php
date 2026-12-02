@props([
    'items' => [],
    'align' => 'right',
])

<div {{ $attributes->merge(['class' => 'relative']) }} x-data="{ open: false }" @click.outside="open = false">
    <button
        type="button"
        aria-label="Abrir menú"
        class="text-gray-500 transition-colors hover:text-gray-700 dark:text-gray-400 dark:hover:text-gray-200"
        @click="open = !open"
    >
        <x-lucide-more-horizontal class="h-5 w-5" />
    </button>

    <div
        x-show="open"
        x-cloak
        x-transition.origin.top.right
        class="absolute top-full z-40 mt-1 w-40 space-y-1 rounded-2xl border border-gray-200 bg-white p-2 shadow-lg dark:border-gray-800 dark:bg-gray-dark {{ $align === 'left' ? 'left-0' : 'right-0' }}"
    >
        @foreach ($items as $item)
            @if (! empty($item['href']))
                <a
                    href="{{ $item['href'] }}"
                    wire:navigate
                    class="flex w-full rounded-lg px-3 py-2 text-left text-theme-xs font-medium text-gray-500 hover:bg-gray-100 hover:text-gray-700 dark:text-gray-400 dark:hover:bg-white/5 dark:hover:text-gray-300"
                    @click="open = false"
                >
                    {{ $item['label'] }}
                </a>
            @else
                <button
                    type="button"
                    class="flex w-full rounded-lg px-3 py-2 text-left text-theme-xs font-medium text-gray-500 hover:bg-gray-100 hover:text-gray-700 dark:text-gray-400 dark:hover:bg-white/5 dark:hover:text-gray-300"
                    @click="open = false; $dispatch('dropdown-action', @js($item['label'] ?? ''))"
                >
                    {{ $item['label'] }}
                </button>
            @endif
        @endforeach

        {{ $slot }}
    </div>
</div>
