@php $commandItems = \App\Data\MenuConfig::commandItems(); @endphp

<div
    x-data
    x-init="$store.commandPalette.setItems(@js($commandItems))"
    x-show="$store.commandPalette.isOpen"
    x-cloak
    class="fixed inset-0 z-99999 flex items-start justify-center bg-gray-900/50 px-4 pt-[12vh] backdrop-blur-[2px]"
    @click.self="$store.commandPalette.close()"
>
    <div class="w-full max-w-xl overflow-hidden rounded-2xl border border-gray-200 bg-white shadow-theme-xl dark:border-gray-800 dark:bg-gray-900">
        <div class="flex items-center gap-3 border-b border-gray-200 px-4 py-3 dark:border-gray-800">
            <x-lucide-search class="h-4 w-4 shrink-0 text-gray-400" />
            <input
                type="text"
                x-model="$store.commandPalette.query"
                placeholder="Ir a una página... (Ctrl+K)"
                class="w-full bg-transparent text-sm text-gray-800 placeholder:text-gray-400 focus:outline-hidden dark:text-white/90"
                @keydown.arrow-down.prevent="$store.commandPalette.move(1)"
                @keydown.arrow-up.prevent="$store.commandPalette.move(-1)"
                @keydown.enter.prevent="$store.commandPalette.select()"
            />
            <x-base.kbd>ESC</x-base.kbd>
        </div>

        <div class="max-h-80 overflow-y-auto p-2 custom-scrollbar">
            <template x-for="(item, idx) in $store.commandPalette.filtered" :key="item.id">
                <button
                    type="button"
                    :class="idx === $store.commandPalette.activeIndex ? 'bg-brand-50 text-brand-600 dark:bg-brand-500/15 dark:text-brand-400' : 'text-gray-700 hover:bg-gray-50 dark:text-gray-300 dark:hover:bg-white/5'"
                    class="flex w-full items-center justify-between gap-3 rounded-lg px-3 py-2 text-left text-sm"
                    @mouseenter="$store.commandPalette.activeIndex = idx"
                    @click="$store.commandPalette.select(item)"
                >
                    <div>
                        <p class="font-medium" x-text="item.label"></p>
                        <p class="text-xs text-gray-400" x-text="item.group"></p>
                    </div>
                    <span class="font-mono text-xs text-gray-400" x-text="item.url"></span>
                </button>
            </template>

            <div x-show="$store.commandPalette.filtered.length === 0" class="py-10 text-center text-sm text-gray-400">
                Sin resultados coincidentes
            </div>
        </div>
    </div>
</div>
