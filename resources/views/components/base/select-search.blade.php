@props([
    'options' => [],
    'selected' => null,
    'placeholder' => 'Search and select...',
    'creatable' => false,
    'state' => 'default',
    'disabled' => false,
    'loading' => false,
    'clearable' => false,
])

@php
    $stateClasses = match ($state) {
        'error' => 'border-error-500 focus:border-error-300 focus:ring-error-500/10',
        'success' => 'border-success-500 focus:border-success-300 focus:ring-success-500/10',
        default => 'border-gray-300 dark:border-gray-700',
    };
@endphp

<div
    x-data="{
        open: false,
        query: '',
        options: @js($options),
        selected: @js($selected),
        creatable: @js($creatable),
        loading: @js($loading),
        get filtered() {
            const q = this.query.trim().toLowerCase();
            if (!q) return this.options;
            return this.options.filter(o => (o.label + ' ' + (o.sub || '')).toLowerCase().includes(q));
        },
        get current() {
            return this.options.find(o => o.value === this.selected) || null;
        },
        get canCreate() {
            const q = this.query.trim();
            if (!this.creatable || !q) return false;
            return !this.options.some(o => o.label.toLowerCase() === q.toLowerCase());
        },
        create() {
            const q = this.query.trim();
            if (!q) return;
            const value = q.toLowerCase().replace(/\s+/g, '-');
            this.options.push({ value, label: q });
            this.selected = value;
            this.open = false;
            this.query = '';
            $dispatch('select-change', { value, created: true });
        },
        clear() {
            this.selected = null;
            this.query = '';
            $dispatch('select-change', { value: null, cleared: true });
        },
    }"
    @click.outside="open = false"
    class="relative"
>
    <div
        role="button"
        tabindex="{{ $disabled ? '-1' : '0' }}"
        :aria-disabled="{{ $disabled ? 'true' : 'false' }}"
        @click="if (!{{ $disabled ? 'true' : 'false' }}) { open = !open; $nextTick(() => $refs.searchInput?.focus()); }"
        @keydown.enter.prevent="if (!{{ $disabled ? 'true' : 'false' }}) { open = !open; $nextTick(() => $refs.searchInput?.focus()); }"
        @keydown.space.prevent="if (!{{ $disabled ? 'true' : 'false' }}) { open = !open; $nextTick(() => $refs.searchInput?.focus()); }"
        class="flex h-11 w-full items-center justify-between gap-2 rounded-lg border bg-transparent px-3.5 text-sm shadow-theme-xs focus:outline-hidden focus:ring-3 {{ $stateClasses }} {{ $disabled ? 'cursor-not-allowed opacity-60' : 'cursor-pointer' }} dark:bg-gray-900"
    >
        <span class="truncate" x-text="current ? current.label : @js($placeholder)" :class="current ? 'text-gray-800 dark:text-white/90' : 'text-gray-400'"></span>
        <span class="flex shrink-0 items-center gap-1.5">
            <span x-show="loading" x-cloak class="h-3.5 w-3.5 animate-spin rounded-full border-2 border-gray-300 border-t-brand-500"></span>
            <button
                type="button"
                x-show="@js($clearable) && selected"
                x-cloak
                class="text-gray-400 hover:text-gray-600"
                @click.stop="clear()"
                aria-label="Limpiar selección"
            >
                <x-lucide-x class="h-3.5 w-3.5" />
            </button>
            <x-lucide-chevrons-up-down class="h-4 w-4 text-gray-400" />
        </span>
    </div>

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
            <template x-if="loading">
                <div class="flex items-center justify-center py-6 text-xs text-gray-400">
                    <span class="mr-2 h-3.5 w-3.5 animate-spin rounded-full border-2 border-gray-300 border-t-brand-500"></span>
                    Cargando opciones...
                </div>
            </template>

            <template x-if="!loading">
                <div class="space-y-0.5">
                    <template x-for="opt in filtered" :key="opt.value">
                        <button
                            type="button"
                            @click="selected = opt.value; open = false; query = ''; $dispatch('select-change', { value: opt.value })"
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

                    <button
                        type="button"
                        x-show="canCreate"
                        x-cloak
                        @click="create()"
                        class="flex w-full items-center gap-2 rounded-lg px-2.5 py-2 text-left text-sm text-brand-600 hover:bg-brand-50/60 dark:text-brand-400 dark:hover:bg-brand-500/10"
                    >
                        <x-lucide-plus class="h-3.5 w-3.5" />
                        <span>Crear "<span x-text="query.trim()"></span>"</span>
                    </button>

                    <p x-show="filtered.length === 0 && !canCreate" class="py-4 text-center text-xs text-gray-400">Sin coincidencias</p>
                </div>
            </template>
        </div>
    </div>
</div>
