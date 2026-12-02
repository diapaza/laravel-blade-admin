@php
    $initialAssets = \App\Data\DeviceData::mapAssets();
@endphp

<div x-data="canvasMap(@js($initialAssets))" class="space-y-5">
        <!-- KPIs -->
        <div class="grid grid-cols-2 gap-4 sm:grid-cols-4">
            <x-base.card content-class="p-4">
                <p class="text-xs text-gray-500 dark:text-gray-400">Equipos</p>
                <p class="mt-1 text-2xl font-bold text-gray-900 dark:text-white" x-text="kpis.total"></p>
            </x-base.card>
            <x-base.card content-class="p-4">
                <p class="text-xs text-gray-500 dark:text-gray-400">Disponibles</p>
                <p class="mt-1 text-2xl font-bold text-success-600 dark:text-success-400" x-text="kpis.available"></p>
            </x-base.card>
            <x-base.card content-class="p-4">
                <p class="text-xs text-gray-500 dark:text-gray-400">Asignados</p>
                <p class="mt-1 text-2xl font-bold text-brand-600 dark:text-brand-400" x-text="kpis.assigned"></p>
            </x-base.card>
            <x-base.card content-class="p-4">
                <p class="text-xs text-gray-500 dark:text-gray-400">Mantenimiento</p>
                <p class="mt-1 text-2xl font-bold text-warning-600 dark:text-warning-400" x-text="kpis.maintenance"></p>
            </x-base.card>
        </div>

        <!-- Toolbar -->
        <x-base.card padding="p-3.5">
            <div class="flex flex-wrap items-center justify-between gap-3">
                <div class="flex flex-wrap items-center gap-2">
                    <x-base.button size="sm" @click="addPreset('rack')"><x-lucide-server class="h-4 w-4" /> + Rack / Estante</x-base.button>
                    <x-base.button size="sm" variant="outline" @click="addPreset('pc')"><x-lucide-monitor class="h-4 w-4" /> + Equipo PC</x-base.button>
                    <x-base.button size="sm" variant="outline" @click="addPreset('server')"><x-lucide-hard-drive class="h-4 w-4" /> + Servidor / Red</x-base.button>
                    <x-base.button size="sm" variant="outline" @click="addPreset('zone')"><x-lucide-square-dashed class="h-4 w-4" /> + Zona Almacén</x-base.button>
                    <x-base.vertical-divider />
                    <label class="inline-flex cursor-pointer items-center gap-1.5 text-xs text-gray-600 dark:text-gray-300">
                        <input type="checkbox" x-model="showGrid" @change="render()" class="rounded border-gray-300 text-brand-500" />
                        Grilla
                    </label>
                    <label class="inline-flex cursor-pointer items-center gap-1.5 text-xs text-gray-600 dark:text-gray-300">
                        <input type="checkbox" x-model="snapToGrid" class="rounded border-gray-300 text-brand-500" />
                        Snap
                    </label>
                </div>
                <div class="flex flex-wrap items-center gap-2">
                    <x-base.button size="sm" variant="outline" ::disabled="!canUndo" title="Deshacer" @click="undo()"><x-lucide-undo-2 class="h-3.5 w-3.5" /></x-base.button>
                    <x-base.button size="sm" variant="outline" ::disabled="!canRedo" title="Rehacer" @click="redo()"><x-lucide-redo-2 class="h-3.5 w-3.5" /></x-base.button>
                    <x-base.button size="sm" variant="outline" @click="zoom(-0.15)">-</x-base.button>
                    <button type="button" @click="resetZoom()" class="min-w-12 text-center text-xs font-semibold text-gray-600 hover:text-brand-500 dark:text-gray-300" x-text="Math.round(scale * 100) + '%'"></button>
                    <x-base.button size="sm" variant="outline" @click="zoom(0.15)">+</x-base.button>
                    <x-base.button size="sm" variant="outline" @click="copyJson()"><x-lucide-code class="h-3.5 w-3.5" /> Copiar JSON</x-base.button>
                    <x-base.button size="sm" variant="outline" @click="exportPng()"><x-lucide-download class="h-3.5 w-3.5" /> Exportar PNG</x-base.button>
                </div>
            </div>
        </x-base.card>

        <!-- Canvas + Side Inspector -->
        <div class="grid grid-cols-1 gap-6 xl:grid-cols-12">
            <div class="xl:col-span-8">
                <div
                    x-ref="canvasHost"
                    class="w-full overflow-hidden rounded-2xl border border-gray-200 bg-white shadow-theme-sm dark:border-gray-800 dark:bg-gray-950"
                ></div>
            </div>

            <div class="xl:col-span-4">
                <x-base.card class="h-full">
                    <div class="mb-4 flex items-center justify-between border-b border-gray-100 pb-3 dark:border-gray-800">
                        <h3 class="text-sm font-semibold text-gray-800 dark:text-white/90">Ficha del Activo</h3>
                        <template x-if="selectedItem">
                            <x-base.button size="sm" variant="danger" @click="deleteSelected()">
                                <x-lucide-trash-2 class="h-3.5 w-3.5" /> Eliminar
                            </x-base.button>
                        </template>
                    </div>

                    <template x-if="!selectedItem">
                        <x-base.empty-state
                            icon="mouse-pointer-click"
                            title="Ningún elemento seleccionado"
                            description="Haz clic sobre cualquier activo o zona en el plano 2D para inspeccionar y editar sus propiedades."
                        />
                    </template>

                    <template x-if="selectedItem">
                        <div class="space-y-4" @focusin="pushHistory()">
                            <div>
                                <x-base.label>Etiqueta</x-base.label>
                                <x-base.input x-model="selectedItem.label" @input="render()" />
                            </div>
                            <template x-if="selectedItem.type !== 'zone'">
                                <div class="space-y-4">
                                    <div class="grid grid-cols-2 gap-3">
                                        <div>
                                            <x-base.label>Código</x-base.label>
                                            <x-base.input x-model="selectedItem.code" @input="render()" />
                                        </div>
                                        <div>
                                            <x-base.label>Estado</x-base.label>
                                            <select
                                                x-model="selectedItem.status"
                                                @change="render()"
                                                class="h-11 w-full rounded-lg border border-gray-300 bg-transparent px-3 text-sm text-gray-800 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90"
                                            >
                                                <option value="Disponible">Disponible</option>
                                                <option value="Asignado">Asignado</option>
                                                <option value="Mantenimiento">Mantenimiento</option>
                                                <option value="Baja">Baja</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div>
                                        <x-base.label>Responsable / Área</x-base.label>
                                        <x-base.input x-model="selectedItem.assignedTo" />
                                    </div>
                                </div>
                            </template>
                            <div class="grid grid-cols-2 gap-3">
                                <div>
                                    <x-base.label>Posición X</x-base.label>
                                    <x-base.input type="number" x-model.number="selectedItem.x" @input="render()" />
                                </div>
                                <div>
                                    <x-base.label>Posición Y</x-base.label>
                                    <x-base.input type="number" x-model.number="selectedItem.y" @input="render()" />
                                </div>
                            </div>
                            <div class="flex items-center justify-between pt-2">
                                <label class="inline-flex items-center gap-2 text-xs font-medium text-gray-700 dark:text-gray-300">
                                    <input type="color" x-model="selectedItem.fill" @input="render()" class="h-7 w-7 cursor-pointer rounded border border-gray-300" />
                                    Color del nodo
                                </label>
                                <label class="inline-flex cursor-pointer items-center gap-1.5 text-xs text-gray-600 dark:text-gray-300">
                                    <input type="checkbox" x-model="selectedItem.locked" @change="render()" class="rounded border-gray-300 text-brand-500" />
                                    Bloquear posición
                                </label>
                            </div>
                        </div>
                    </template>
                </x-base.card>
            </div>
        </div>
    </div>