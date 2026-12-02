@props([
    'options' => [],
    'selected' => null,
    'placeholder' => 'Search and select...',
])

<div
    x-data="{
        open: false,
        query: '',
        options: @js($options),
        selected: @js($selected),
        get filtered() {
            const q = this.query.trim().toLowerCase();
            if (!q) return this.options;
            return this.options.filter(o => (o.label + ' ' + (o.sub || '')).toLowerCase().includes(q));
        },
        get current() {
            return this.options.find(o => o.value === this.selected) || null;
        }
    }"
    @click.outside="open = false"
    class="relative"
>
    <button
        type="button"
        @click="open = !open; $nextTick(() => $refs.searchInput?.focus())"
        class="flex h-11 w-full items-center justify-between rounded-lg border border-gray-300 bg-transparent px-3.5 text-sm shadow-theme-xs dark:border-gray-700 dark:bg-gray-900"
    >
        <span x-text="current ? current.label : @js($placeholder)" :class="current ? 'text-gray-800 dark:text-white/90' : 'text-gray-400'"></span>
        <x-lucide-chevrons-up-down class="h-4 w-4 text-gray-400" />
    </button>

    <div
        x-show="open"
        x-cloak
        x-transition
        class="absolute left-0 top-full z-40 mt-1.5 w-full rounded-xl border border-gray-200 bg-white p-2 shadow-theme-lg dark:border-gray-800 dark:bg-gray-900"
    >
        <div class="relative mb-2">
            <x-lucide-search class="pointer-events-none absolute left-2.5 top-1/2 h-3.5 w-3.5 -translate-y-1/2 text-gray-400" />
            <input
                x-ref="searchInput"
                x-model="query"
                type="text"
                placeholder="Filtrar opciones..."
                class="h-9 w-full rounded-lg border border-gray-200 bg-gray-50 pl-8 pr-3 text-xs text-gray-800 outline-none focus:border-brand-400 dark:border-gray-800 dark:bg-gray-950 dark:text-white"
            />
        </div>
        <div class="max-h-52 space-y-0.5 overflow-y-auto">
            <template x-for="opt in filtered" :key="opt.value">
                <button
                    type="button"
                    @click="selected = opt.value; open = false; query = ''"
                    class="flex w-full items-center justify-between rounded-lg px-2.5 py-2 text-left text-sm hover:bg-gray-50 dark:hover:bg-white/5"
                    :class="selected === opt.value ? 'bg-brand-50/70 text-brand-600 dark:bg-brand-500/15 dark:text-brand-400' : 'text-gray-700 dark:text-gray-300'"
                >
                    <div>
                        <p class="font-medium" x-text="opt.label"></p>
                        <p x-show="opt.sub" class="text-[11px] text-gray-400" x-text="opt.sub"></p>
                    </div>
                    <x-lucide-check x-show="selected === opt.value" class="h-4 w-4 shrink-0 text-brand-500" />
                </button>
            </template>
            <p x-show="filtered.length === 0" class="py-4 text-center text-xs text-gray-400">Sin coincidencias</p>
        </div>
    </div>
</div>
