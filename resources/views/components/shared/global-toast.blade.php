<div
    x-data
    class="pointer-events-none fixed bottom-5 right-5 z-99999 flex w-full max-w-sm flex-col gap-2.5"
>
    <template x-for="item in $store.toast.items" :key="item.id">
        <div
            x-transition
            :class="{
                'border-success-500/40 bg-success-50 text-success-800 dark:bg-gray-900 dark:text-success-400': item.type === 'success',
                'border-error-500/40 bg-error-50 text-error-800 dark:bg-gray-900 dark:text-error-400': item.type === 'error',
                'border-warning-500/40 bg-warning-50 text-warning-800 dark:bg-gray-900 dark:text-warning-400': item.type === 'warning',
                'border-brand-500/40 bg-white text-gray-800 dark:bg-gray-900 dark:text-white/90': item.type === 'info',
            }"
            class="pointer-events-auto flex items-start justify-between gap-3 rounded-xl border px-4 py-3 text-sm shadow-theme-lg"
        >
            <div class="min-w-0 flex-1">
                <p class="font-medium" x-text="item.message"></p>
                <p x-show="item.description" class="mt-0.5 text-xs opacity-80" x-text="item.description"></p>
            </div>
            <button type="button" class="shrink-0 opacity-60 hover:opacity-100" @click="$store.toast.dismiss(item.id)">
                <x-lucide-x class="h-4 w-4" />
            </button>
        </div>
    </template>
</div>
