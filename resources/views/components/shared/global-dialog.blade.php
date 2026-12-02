<div
    x-data
    x-show="$store.dialog.isOpen"
    x-cloak
    class="fixed inset-0 z-99999 flex items-center justify-center bg-gray-900/50 p-4 backdrop-blur-[2px]"
    @click.self="$store.dialog.cancel()"
    @keydown.escape.window="$store.dialog.isOpen && $store.dialog.cancel()"
>
    <div class="w-full max-w-md rounded-2xl border border-gray-200 bg-white p-6 shadow-theme-xl dark:border-gray-800 dark:bg-gray-900">
        <div class="flex items-start gap-3.5">
            <div
                :class="$store.dialog.destructive ? 'bg-error-50 text-error-600 dark:bg-error-500/15' : 'bg-brand-50 text-brand-600 dark:bg-brand-500/15'"
                class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl"
            >
                <x-lucide-alert-triangle x-show="$store.dialog.destructive" class="h-5 w-5" />
                <x-lucide-info x-show="!$store.dialog.destructive" class="h-5 w-5" />
            </div>
            <div>
                <h3 class="text-base font-semibold text-gray-800 dark:text-white/90" x-text="$store.dialog.title"></h3>
                <p class="mt-1 text-sm text-gray-500 dark:text-gray-400" x-text="$store.dialog.description"></p>
            </div>
        </div>

        <div class="mt-6 flex justify-end gap-3">
            <x-base.button
                x-show="$store.dialog.mode === 'confirm'"
                variant="outline"
                size="sm"
                @click="$store.dialog.cancel()"
            >
                <span x-text="$store.dialog.cancelLabel"></span>
            </x-base.button>
            <x-base.button
                size="sm"
                x-bind:class="$store.dialog.destructive ? '!bg-error-500 hover:!bg-error-600 text-white' : ''"
                @click="$store.dialog.accept()"
            >
                <span x-text="$store.dialog.confirmLabel"></span>
            </x-base.button>
        </div>
    </div>
</div>
