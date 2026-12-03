<div
    x-data
    aria-live="polite"
    class="pointer-events-none fixed bottom-5 right-5 z-99999 flex w-full max-w-sm flex-col gap-2.5"
>
    <template x-for="item in $store.toast.items" :key="item.id">
        <div
            role="status"
            :data-state="item.closing ? 'closing' : 'open'"
            :style="`--toast-duration: ${item.durationMs}ms`"
            :class="{
                'border-success-500/40 bg-success-50 text-success-800 dark:bg-gray-900 dark:text-success-400': item.type === 'success',
                'border-error-500/40 bg-error-50 text-error-800 dark:bg-gray-900 dark:text-error-400': item.type === 'error',
                'border-warning-500/40 bg-warning-50 text-warning-800 dark:bg-gray-900 dark:text-warning-400': item.type === 'warning',
                'border-brand-500/40 bg-white text-gray-800 dark:bg-gray-900 dark:text-white/90': item.type === 'info',
            }"
            class="toast-item pointer-events-auto relative overflow-hidden rounded-xl border px-4 py-3 text-sm shadow-theme-lg"
        >
            <div class="flex items-start justify-between gap-3">
                <span class="mt-0.5 shrink-0">
                    <x-lucide-check-circle-2 x-show="item.type === 'success'" class="h-4 w-4 text-success-500" />
                    <x-lucide-alert-circle x-show="item.type === 'error'" class="h-4 w-4 text-error-500" />
                    <x-lucide-alert-triangle x-show="item.type === 'warning'" class="h-4 w-4 text-warning-500" />
                    <x-lucide-info x-show="item.type === 'info'" class="h-4 w-4 text-brand-500" />
                </span>

                <div class="min-w-0 flex-1">
                    <p class="font-medium" x-text="item.message"></p>
                    <p x-show="item.description" class="mt-0.5 text-xs opacity-80" x-text="item.description"></p>
                </div>

                <button
                    type="button"
                    aria-label="Cerrar notificación"
                    class="shrink-0 rounded-md p-0.5 opacity-60 transition-opacity hover:opacity-100"
                    @click="$store.toast.dismiss(item.id)"
                >
                    <x-lucide-x class="h-4 w-4" />
                </button>
            </div>

            <span
                class="toast-progress pointer-events-none absolute bottom-0 left-0 h-0.5 w-full origin-left"
                :class="{
                    'bg-success-500': item.type === 'success',
                    'bg-error-500': item.type === 'error',
                    'bg-warning-500': item.type === 'warning',
                    'bg-brand-500': item.type === 'info',
                }"
            ></span>
        </div>
    </template>
</div>
