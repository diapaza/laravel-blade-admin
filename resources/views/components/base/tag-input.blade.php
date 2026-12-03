@props([
    'tags' => [],
    'placeholder' => 'Escribe y presiona Enter...',
])

<div
    x-data="{
        tags: @js($tags),
        draft: '',
        add() {
            const v = this.draft.trim();
            if (v && !this.tags.includes(v)) this.tags = [...this.tags, v];
            this.draft = '';
        },
        remove(i) { this.tags = this.tags.filter((_, idx) => idx !== i); }
    }"
    x-modelable="tags"
    {{ $attributes->whereStartsWith('x-model')->merge(['class' => 'flex min-h-11 w-full flex-wrap items-center gap-1.5 rounded-lg border border-gray-300 bg-transparent px-3 py-2 text-sm shadow-theme-xs focus-within:border-brand-300 focus-within:ring-3 focus-within:ring-brand-500/10 dark:border-gray-700 dark:bg-gray-900']) }}
>
    <template x-for="(tag, idx) in tags" :key="tag">
        <span class="inline-flex items-center gap-1 rounded-full bg-brand-50 px-2.5 py-0.5 text-xs font-medium text-brand-600 dark:bg-brand-500/15 dark:text-brand-400">
            <span x-text="tag"></span>
            <button type="button" class="hover:text-brand-800" @click="remove(idx)">×</button>
        </span>
    </template>
    <input
        type="text"
        x-model="draft"
        placeholder="{{ $placeholder }}"
        class="min-w-[120px] flex-1 bg-transparent text-sm text-gray-800 placeholder:text-gray-400 focus:outline-hidden dark:text-white/90"
        @keydown.enter.prevent="add()"
        @keydown.comma.prevent="add()"
    />
</div>
