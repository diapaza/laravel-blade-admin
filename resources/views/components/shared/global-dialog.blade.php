@props([
    'title' => null,
    'description' => null,
])

<div
    x-data
    x-cloak
    x-bind:class="$store.dialog.isOpen ? 'flex' : 'hidden'"
    class="fixed inset-0 z-99999 items-center justify-center bg-gray-900/50 p-4 backdrop-blur-[2px]"
    role="dialog"
    aria-modal="true"
    @click.self="$store.dialog.cancel()"
    @keydown.escape.window="$store.dialog.isOpen && $store.dialog.cancel()"
>
    <div class="w-full max-w-md rounded-2xl border border-gray-200 bg-white p-6 shadow-theme-xl dark:border-gray-800 dark:bg-gray-900">
        <div class="flex items-start gap-3.5">
            <div
                :class="{
                    'bg-warning-50 text-warning-600 dark:bg-warning-500/15 dark:text-warning-400': $store.dialog.icon === 'warning',
                    'bg-error-50 text-error-600 dark:bg-error-500/15 dark:text-error-400': $store.dialog.icon === 'danger',
                    'bg-success-50 text-success-600 dark:bg-success-500/15 dark:text-success-400': $store.dialog.icon === 'success',
                    'bg-brand-50 text-brand-600 dark:bg-brand-500/15 dark:text-brand-400': $store.dialog.icon === 'info' || $store.dialog.icon === 'question',
                }"
                class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl"
            >
                <x-lucide-alert-triangle x-bind:class="$store.dialog.icon === 'warning' ? '' : 'hidden'" class="h-5 w-5" />
                <x-lucide-alert-circle x-bind:class="$store.dialog.icon === 'danger' ? '' : 'hidden'" class="h-5 w-5" />
                <x-lucide-circle-check x-bind:class="$store.dialog.icon === 'success' ? '' : 'hidden'" class="h-5 w-5" />
                <x-lucide-info x-bind:class="$store.dialog.icon === 'info' ? '' : 'hidden'" class="h-5 w-5" />
                <x-lucide-circle-help x-bind:class="$store.dialog.icon === 'question' ? '' : 'hidden'" class="h-5 w-5" />
            </div>

            <div class="min-w-0 flex-1">
                <h3 class="text-base font-semibold text-gray-800 dark:text-white/90" x-text="$store.dialog.title"></h3>
                <p x-bind:class="$store.dialog.description ? 'mt-1 text-sm text-gray-500 dark:text-gray-400' : 'hidden'" x-text="$store.dialog.description"></p>

                <div x-bind:class="$store.dialog.mode === 'prompt' ? 'mt-4' : 'hidden'">
                    <x-base.input
                        x-ref="promptInput"
                        id="global-dialog-prompt"
                        x-model="$store.dialog.promptValue"
                        ::placeholder="$store.dialog.placeholder"
                        @keydown.enter.prevent="$store.dialog.accept()"
                    />
                </div>
            </div>
        </div>

        <div class="mt-6 flex justify-end gap-3">
            <span x-bind:class="$store.dialog.mode !== 'alert' ? '' : 'hidden'">
                <x-base.button variant="outline" size="sm" @click="$store.dialog.cancel()">
                    <span x-text="$store.dialog.cancelLabel"></span>
                </x-base.button>
            </span>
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
