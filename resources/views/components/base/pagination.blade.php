@props([
    'currentPage' => 1,
    'totalPages' => 10,
])

<div
    x-data="{
        page: {{ (int) $currentPage }},
        total: {{ (int) $totalPages }},
        pages() {
            const p = [];
            const start = Math.max(1, this.page - 1);
            const end = Math.min(this.total, this.page + 1);
            for (let i = start; i <= end; i++) p.push(i);
            return p;
        }
    }"
    {{ $attributes->merge(['class' => 'flex flex-wrap items-center justify-between gap-3']) }}
>
    <p class="text-xs text-gray-500 dark:text-gray-400">
        Página <span class="font-semibold text-gray-800 dark:text-white" x-text="page"></span>
        de <span class="font-semibold text-gray-800 dark:text-white" x-text="total"></span>
    </p>
    <div class="inline-flex items-center gap-1">
        <button
            type="button"
            @click="if (page > 1) page--"
            :disabled="page <= 1"
            class="inline-flex h-8 items-center gap-1 rounded-lg border border-gray-200 bg-white px-2.5 text-xs font-medium text-gray-600 hover:bg-gray-50 disabled:opacity-40 dark:border-gray-800 dark:bg-gray-900 dark:text-gray-300"
        >
            <x-lucide-chevron-left class="h-3.5 w-3.5" /> Anterior
        </button>

        <template x-for="num in pages()" :key="num">
            <button
                type="button"
                @click="page = num"
                class="flex h-8 w-8 items-center justify-center rounded-lg text-xs font-medium transition-colors"
                :class="page === num
                    ? 'bg-brand-500 text-white'
                    : 'border border-gray-200 bg-white text-gray-600 hover:bg-gray-50 dark:border-gray-800 dark:bg-gray-900 dark:text-gray-300'"
                x-text="num"
            ></button>
        </template>

        <button
            type="button"
            @click="if (page < total) page++"
            :disabled="page >= total"
            class="inline-flex h-8 items-center gap-1 rounded-lg border border-gray-200 bg-white px-2.5 text-xs font-medium text-gray-600 hover:bg-gray-50 disabled:opacity-40 dark:border-gray-800 dark:bg-gray-900 dark:text-gray-300"
        >
            Siguiente <x-lucide-chevron-right class="h-3.5 w-3.5" />
        </button>
    </div>
</div>
