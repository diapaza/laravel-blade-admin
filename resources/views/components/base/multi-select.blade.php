@props([
    'options' => [],
    'selected' => [],
    'placeholder' => 'Select options...',
])

<div
    x-data="{
        open: false,
        options: @js($options),
        selected: @js($selected),
        toggle(val) {
            if (this.selected.includes(val)) {
                this.selected = this.selected.filter(v => v !== val);
            } else {
                this.selected = [...this.selected, val];
            }
        },
        labelFor(val) {
            const found = this.options.find(o => o.value === val);
            return found ? found.label : val;
        }
    }"
    x-modelable="selected"
    @click.outside="open = false"
    {{ $attributes->whereStartsWith('x-model')->merge(['class' => 'relative']) }}
>
    <div
        @click="open = !open"
        class="flex min-h-11 w-full cursor-pointer flex-wrap items-center gap-1.5 rounded-lg border border-gray-300 bg-transparent px-3 py-1.5 text-sm shadow-theme-xs dark:border-gray-700 dark:bg-gray-900"
    >
        <template x-if="selected.length === 0">
            <span class="text-gray-400 dark:text-white/30">{{ $placeholder }}</span>
        </template>
        <template x-for="val in selected" :key="val">
            <span class="inline-flex items-center gap-1 rounded-md bg-brand-50 px-2 py-0.5 text-xs font-medium text-brand-700 dark:bg-brand-500/15 dark:text-brand-300">
                <span x-text="labelFor(val)"></span>
                <button type="button" @click.stop="toggle(val)" class="hover:text-brand-900 dark:hover:text-white">
                    <x-lucide-x class="h-3 w-3" />
                </button>
            </span>
        </template>
        <x-lucide-chevron-down class="ml-auto h-4 w-4 text-gray-400" />
    </div>

    <div
        x-show="open"
        x-cloak
        x-transition
        class="absolute left-0 top-full z-40 mt-1.5 max-h-56 w-full overflow-y-auto rounded-xl border border-gray-200 bg-white p-1.5 shadow-theme-lg dark:border-gray-800 dark:bg-gray-900"
    >
        <template x-for="opt in options" :key="opt.value">
            <button
                type="button"
                @click="toggle(opt.value)"
                class="flex w-full items-center justify-between rounded-lg px-3 py-2 text-left text-sm transition-colors hover:bg-gray-50 dark:hover:bg-white/5"
                :class="selected.includes(opt.value) ? 'font-medium text-brand-600 dark:text-brand-400' : 'text-gray-700 dark:text-gray-300'"
            >
                <span x-text="opt.label"></span>
                <x-lucide-check x-show="selected.includes(opt.value)" class="h-4 w-4 text-brand-500" />
            </button>
        </template>
    </div>
</div>
