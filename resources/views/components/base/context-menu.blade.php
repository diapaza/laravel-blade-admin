@props([
    'items' => [],
])

<div
    x-data="{
        open: false,
        x: 0,
        y: 0,
        show(e) {
            e.preventDefault();
            this.x = Math.min(e.clientX, window.innerWidth - 220);
            this.y = Math.min(e.clientY, window.innerHeight - 240);
            this.open = true;
        }
    }"
    @contextmenu="show($event)"
    @click.window="open = false"
    @keydown.escape.window="open = false"
    {{ $attributes }}
>
    {{ $slot }}

    <template x-teleport="body">
        <div
            x-show="open"
            x-cloak
            x-transition.opacity.duration.100ms
            :style="`left: ${x}px; top: ${y}px;`"
            class="fixed z-999999 w-52 rounded-xl border border-gray-200 bg-white p-1.5 shadow-theme-xl dark:border-gray-800 dark:bg-gray-900"
        >
            @foreach ($items as $item)
                @if (!empty($item['divider']))
                    <hr class="my-1 border-gray-100 dark:border-gray-800" />
                @else
                    <button
                        type="button"
                        @click="open = false; window.$toast?.info(@js($item['label']), @js($item['toast'] ?? 'Acción ejecutada desde menú contextual.'))"
                        class="flex w-full items-center justify-between rounded-lg px-3 py-2 text-left text-xs font-medium {{ !empty($item['danger']) ? 'text-error-600 hover:bg-error-50 dark:text-error-400 dark:hover:bg-error-500/10' : 'text-gray-700 hover:bg-gray-100 dark:text-gray-200 dark:hover:bg-white/5' }}"
                    >
                        <span class="flex items-center gap-2">
                            @if (!empty($item['icon']))
                                <x-dynamic-component :component="'lucide-' . $item['icon']" class="h-3.5 w-3.5" />
                            @endif
                            <span>{{ $item['label'] }}</span>
                        </span>
                        @if (!empty($item['shortcut']))
                            <span class="text-[10px] text-gray-400">{{ $item['shortcut'] }}</span>
                        @endif
                    </button>
                @endif
            @endforeach
        </div>
    </template>
</div>
