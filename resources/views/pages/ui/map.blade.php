@php
    $initialAssets = [
        ['id' => 'zone-1', 'type' => 'zone', 'label' => 'Zona A · Servidores', 'x' => 20, 'y' => 20, 'width' => 360, 'height' => 220, 'fill' => '#465FFF'],
        ['id' => 'zone-2', 'type' => 'zone', 'label' => 'Zona B · Estaciones TI', 'x' => 420, 'y' => 20, 'width' => 360, 'height' => 220, 'fill' => '#10B981'],
        ['id' => 'srv-1', 'type' => 'rect', 'label' => 'Rack Principal 01', 'code' => 'INV-RCK-001', 'category' => 'Rack', 'status' => 'Asignado', 'assignedTo' => 'DataCenter', 'x' => 40, 'y' => 60, 'width' => 140, 'height' => 56, 'fill' => '#1D2D44'],
        ['id' => 'srv-2', 'type' => 'rect', 'label' => 'Servidor Backup', 'code' => 'INV-SRV-014', 'category' => 'Servidor', 'status' => 'Mantenimiento', 'assignedTo' => 'Infraestructura', 'x' => 200, 'y' => 60, 'width' => 150, 'height' => 56, 'fill' => '#0EA5E9'],
        ['id' => 'pc-1', 'type' => 'rect', 'label' => 'Workstation Dev 01', 'code' => 'INV-PC-104', 'category' => 'Workstation', 'status' => 'Disponible', 'assignedTo' => 'Soporte TI', 'x' => 440, 'y' => 60, 'width' => 150, 'height' => 56, 'fill' => '#465FFF'],
        ['id' => 'pc-2', 'type' => 'rect', 'label' => 'Workstation QA 02', 'code' => 'INV-PC-108', 'category' => 'Workstation', 'status' => 'Asignado', 'assignedTo' => 'Equipo QA', 'x' => 610, 'y' => 60, 'width' => 150, 'height' => 56, 'fill' => '#6366F1'],
    ];
@endphp

<x-layouts.admin title="Interactive Map 2D">
    <x-shared.page-breadcrumb pageTitle="Interactive Map 2D" />

    <div x-data="canvasMap(@js($initialAssets))" class="space-y-5">
        <div class="grid grid-cols-2 gap-4 sm:grid-cols-4">
            <x-base.card padding="p-4">
                <p class="text-xs text-gray-500 dark:text-gray-400">Total Activos</p>
                <p class="mt-1 text-2xl font-bold text-gray-900 dark:text-white" x-text="kpis.total"></p>
            </x-base.card>
            <x-base.card padding="p-4">
                <p class="text-xs text-gray-500 dark:text-gray-400">Disponibles</p>
                <p class="mt-1 text-2xl font-bold text-success-600 dark:text-success-400" x-text="kpis.available"></p>
            </x-base.card>
            <x-base.card padding="p-4">
                <p class="text-xs text-gray-500 dark:text-gray-400">Asignados</p>
                <p class="mt-1 text-2xl font-bold text-brand-600 dark:text-brand-400" x-text="kpis.assigned"></p>
            </x-base.card>
            <x-base.card padding="p-4">
                <p class="text-xs text-gray-500 dark:text-gray-400">Mantenimiento</p>
                <p class="mt-1 text-2xl font-bold text-warning-600 dark:text-warning-400" x-text="kpis.maintenance"></p>
            </x-base.card>
        </div>

        <x-shared.component-card title="Plano 2D Almacén TI (Konva)" desc="Arrastra activos, haz zoom, agrega nodos y exporta el plano en PNG o JSON">
            <div class="mb-4 flex flex-wrap items-center justify-between gap-2">
                <div class="flex flex-wrap gap-2">
                    <x-base.button size="sm" @click="addPreset('pc')"><x-lucide-monitor class="h-4 w-4" /> + PC</x-base.button>
                    <x-base.button size="sm" variant="outline" @click="addPreset('rack')"><x-lucide-server class="h-4 w-4" /> + Rack</x-base.button>
                    <x-base.button size="sm" variant="outline" @click="addPreset('zone')"><x-lucide-square-dashed class="h-4 w-4" /> + Zona</x-base.button>
                    <x-base.button size="sm" variant="danger" x-show="selectedId" @click="deleteSelected()">Eliminar</x-base.button>
                </div>
                <div class="flex flex-wrap items-center gap-2">
                    <x-base.button size="sm" variant="outline" @click="zoom(-0.15)">-</x-base.button>
                    <span class="text-xs font-medium text-gray-500" x-text="Math.round(scale * 100) + '%'"></span>
                    <x-base.button size="sm" variant="outline" @click="zoom(0.15)">+</x-base.button>
                    <x-base.button size="sm" variant="outline" @click="copyJson()">JSON</x-base.button>
                    <x-base.button size="sm" variant="outline" @click="exportPng()">Exportar PNG</x-base.button>
                </div>
            </div>

            <div
                x-ref="canvasHost"
                class="w-full overflow-hidden rounded-xl border border-gray-200 bg-white dark:border-gray-800 dark:bg-gray-950"
            ></div>
        </x-shared.component-card>
    </div>
</x-layouts.admin>
