@props([
    'items' => [],
    'depth' => 0,
])

@foreach ($items as $item)
    @if (! empty($item['divider']))
        <hr class="my-1 border-gray-100 dark:border-gray-800" />
    @else
        @php $hasChildren = ! empty($item['children']); @endphp
        <div
            class="relative"
            @if ($hasChildren)
                x-data="{ subOpen: false }"
                @mouseenter="subOpen = true"
                @mouseleave="subOpen = false"
            @endif
        >
            <button
                type="button"
                @if (! $hasChildren)
                    @click="open = false; window.$toast?.info(@js($item['label']), @js($item['toast'] ?? 'Acción ejecutada desde menú contextual.'))"
                @endif
                class="flex w-full items-center justify-between gap-3 rounded-lg px-3 py-2 text-left text-xs font-medium {{ ! empty($item['danger']) ? 'text-error-600 hover:bg-error-50 dark:text-error-400 dark:hover:bg-error-500/10' : 'text-gray-700 hover:bg-gray-100 dark:text-gray-200 dark:hover:bg-white/5' }}"
            >
                <span class="flex min-w-0 items-center gap-2">
                    @if (! empty($item['icon']))
                        <x-dynamic-component :component="'lucide-' . $item['icon']" class="h-3.5 w-3.5 shrink-0" />
                    @endif
                    <span class="truncate">{{ $item['label'] }}</span>
                </span>
                @if (! empty($item['shortcut']))
                    <span class="shrink-0 text-[10px] text-gray-400">{{ $item['shortcut'] }}</span>
                @elseif ($hasChildren)
                    <x-lucide-chevron-right class="h-3.5 w-3.5 shrink-0 text-gray-400" />
                @endif
            </button>

            @if ($hasChildren)
                <div
                    x-show="subOpen"
                    x-cloak
                    x-transition.opacity.duration.75ms
                    class="absolute left-full top-0 z-10 ml-1 w-48 rounded-xl border border-gray-200 bg-white p-1.5 shadow-theme-xl dark:border-gray-800 dark:bg-gray-900 {{ $depth >= 1 ? 'left-auto right-full mr-1 ml-0' : '' }}"
                >
                    <x-base.context-menu-items :items="$item['children']" :depth="$depth + 1" />
                </div>
            @endif
        </div>
    @endif
@endforeach
