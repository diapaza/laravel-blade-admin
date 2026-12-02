@props([
    'items' => [],
    'placeholder' => 'Ir a una vista o ejecutar acción... (Ctrl+K)',
])

<div
    x-data
    x-init="$store.commandPalette.setItems(@js($items))"
    x-effect="if ($store.commandPalette.isOpen) $nextTick(() => $refs.paletteInput?.focus())"
    x-show="$store.commandPalette.isOpen"
    x-cloak
    x-transition.opacity.duration.120ms
    class="fixed inset-0 z-99999 flex items-start justify-center bg-gray-900/50 px-4 pt-[12vh] backdrop-blur-[2px]"
    role="dialog"
    aria-modal="true"
    aria-label="Command palette"
    @click.self="$store.commandPalette.close()"
    @keydown.escape.window="$store.commandPalette.close()"
>
    <div class="w-full max-w-xl overflow-hidden rounded-2xl border border-gray-200 bg-white shadow-theme-xl dark:border-gray-800 dark:bg-gray-900">
        <div class="flex items-center gap-3 border-b border-gray-200 px-4 py-3 dark:border-gray-800">
            <x-lucide-search class="h-4 w-4 shrink-0 text-gray-400" />
            <input
                x-ref="paletteInput"
                id="command-palette-input"
                type="text"
                x-model="$store.commandPalette.query"
                @input="$store.commandPalette.activeIndex = 0"
                placeholder="{{ $placeholder }}"
                role="combobox"
                aria-autocomplete="list"
                aria-controls="command-palette-list"
                aria-expanded="true"
                class="w-full bg-transparent text-sm text-gray-800 placeholder:text-gray-400 focus:outline-hidden dark:text-white/90"
                @keydown.arrow-down.prevent="$store.commandPalette.move(1)"
                @keydown.arrow-up.prevent="$store.commandPalette.move(-1)"
                @keydown.enter.prevent="$store.commandPalette.select()"
            />
            <x-base.kbd>ESC</x-base.kbd>
        </div>

        <div id="command-palette-list" role="listbox" class="custom-scrollbar max-h-80 overflow-y-auto p-2">
            <template x-for="(item, idx) in $store.commandPalette.filtered" :key="item.id">
                <div>
                    <div
                        x-show="idx === 0 || $store.commandPalette.filtered[idx - 1].group !== item.group"
                        class="px-3 pb-1 pt-3 text-[11px] font-semibold uppercase tracking-wider text-gray-400 first:pt-1"
                    >
                        <span x-text="item.group"></span>
                    </div>

                    <button
                        type="button"
                        role="option"
                        :aria-selected="idx === $store.commandPalette.activeIndex"
                        :class="idx === $store.commandPalette.activeIndex
                            ? 'bg-brand-50 text-brand-600 dark:bg-brand-500/15 dark:text-brand-400'
                            : 'text-gray-700 hover:bg-gray-50 dark:text-gray-300 dark:hover:bg-white/5'"
                        class="flex w-full items-center justify-between gap-3 rounded-lg px-3 py-2 text-left text-sm"
                        @mouseenter="$store.commandPalette.activeIndex = idx"
                        @click="$store.commandPalette.select(item)"
                    >
                        <span class="flex min-w-0 items-center gap-3">
                            <span class="flex h-7 w-7 shrink-0 items-center justify-center rounded-lg bg-white text-gray-500 shadow-theme-xs dark:bg-gray-800 dark:text-gray-400">
                                <x-lucide-corner-down-right class="h-3.5 w-3.5" />
                            </span>
                            <span>
                                <span class="block whitespace-nowrap font-medium" x-text="item.label"></span>
                                <span class="block whitespace-nowrap text-xs text-gray-400" x-text="item.description || item.url"></span>
                            </span>
                        </span>
                        <span class="shrink-0 font-mono text-[11px] text-gray-400" x-text="item.url"></span>
                    </button>
                </div>
            </template>

            <div x-show="$store.commandPalette.filtered.length === 0" class="py-10 text-center text-sm text-gray-400">
                Sin resultados coincidentes
            </div>
        </div>

        <div class="flex items-center justify-between border-t border-gray-100 px-4 py-2.5 text-[11px] text-gray-400 dark:border-gray-800">
            <span class="inline-flex items-center gap-3">
                <span class="inline-flex items-center gap-1"><x-base.kbd>↑</x-base.kbd><x-base.kbd>↓</x-base.kbd> navegar</span>
                <span class="inline-flex items-center gap-1"><x-base.kbd>↵</x-base.kbd> abrir</span>
            </span>
            <span class="inline-flex items-center gap-1"><x-base.kbd>ESC</x-base.kbd> cerrar</span>
        </div>
    </div>
</div>
