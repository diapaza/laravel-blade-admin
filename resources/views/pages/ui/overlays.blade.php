<x-layouts.admin title="Tooltips & Popovers">
    <x-shared.page-breadcrumb pageTitle="Tooltips & Popovers" />

    <div class="space-y-6">
        <x-shared.component-card title="Tooltips (4 posiciones)">
            <div class="flex flex-wrap items-center gap-4 py-4">
                <x-base.tooltip text="Tooltip superior" position="top">
                    <x-base.button size="sm" variant="outline">Top</x-base.button>
                </x-base.tooltip>
                <x-base.tooltip text="Tooltip inferior" position="bottom">
                    <x-base.button size="sm" variant="outline">Bottom</x-base.button>
                </x-base.tooltip>
                <x-base.tooltip text="Tooltip izquierdo" position="left">
                    <x-base.button size="sm" variant="outline">Left</x-base.button>
                </x-base.tooltip>
                <x-base.tooltip text="Tooltip derecho" position="right">
                    <x-base.button size="sm" variant="outline">Right</x-base.button>
                </x-base.tooltip>
            </div>
        </x-shared.component-card>

        <x-shared.component-card title="Popovers Interactivos">
            <div class="flex flex-wrap items-center gap-4 py-2">
                <x-base.popover title="Resumen de Almacén">
                    <x-slot:trigger>
                        <x-base.button size="sm">Ver resumen rápido</x-base.button>
                    </x-slot:trigger>
                    <p class="text-xs text-gray-500 dark:text-gray-400">
                        8 activos registrados en 4 zonas operativas. 4 disponibles para asignación inmediata.
                    </p>
                    <div class="mt-3 flex justify-end">
                        <x-base.button size="sm" variant="outline" @click="open = false">Entendido</x-base.button>
                    </div>
                </x-base.popover>

                <x-base.popover title="Copiar Token API">
                    <x-slot:trigger>
                        <x-base.button variant="outline" size="sm">Credencial rápida</x-base.button>
                    </x-slot:trigger>
                    <div class="space-y-2.5">
                        <code class="block rounded-lg bg-gray-100 px-2.5 py-1.5 text-xs text-gray-700 dark:bg-gray-800 dark:text-gray-300">
                            tk_live_9f8a7b6c5d4e
                        </code>
                        <x-base.copy-button text="tk_live_9f8a7b6c5d4e" label="Copiar token" />
                    </div>
                </x-base.popover>
            </div>
        </x-shared.component-card>
    </div>
</x-layouts.admin>
