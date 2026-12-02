@php
    $fileMenu = [
        ['label' => 'Abrir archivo', 'icon' => 'external-link', 'shortcut' => 'Enter'],
        ['label' => 'Renombrar', 'icon' => 'pencil', 'shortcut' => 'F2'],
        ['label' => 'Duplicar', 'icon' => 'copy', 'shortcut' => 'Ctrl+D'],
        ['label' => 'Descargar', 'icon' => 'download'],
        ['divider' => true],
        ['label' => 'Compartir enlace', 'icon' => 'share-2'],
        ['divider' => true],
        ['label' => 'Eliminar archivo', 'icon' => 'trash-2', 'danger' => true, 'shortcut' => 'Del'],
    ];

    $files = [
        ['name' => 'Reporte_Q4_2026.pdf', 'meta' => '2.4 MB · Modificado hoy', 'icon' => 'file-text', 'color' => 'text-error-500 bg-error-50 dark:bg-error-500/15'],
        ['name' => 'Arquitectura_Sistema.fig', 'meta' => '18.2 MB · Equipo Diseño', 'icon' => 'layers', 'color' => 'text-brand-500 bg-brand-50 dark:bg-brand-500/15'],
        ['name' => 'Inventario_Almacen.xlsx', 'meta' => '840 KB · Operaciones', 'icon' => 'table', 'color' => 'text-success-600 bg-success-50 dark:bg-success-500/15'],
        ['name' => 'Backup_Produccion.sql', 'meta' => '412 MB · Infraestructura', 'icon' => 'database', 'color' => 'text-warning-600 bg-warning-50 dark:bg-warning-500/15'],
    ];
@endphp

<x-layouts.admin title="Context Menu">
    <x-shared.page-breadcrumb pageTitle="Context Menu" />

    <div class="space-y-6">
        <x-shared.component-card title="File Manager Context Area" desc="Haz clic derecho sobre cualquier archivo o tarjeta para abrir el menú contextual">
            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4">
                @foreach ($files as $file)
                    <x-base.context-menu :items="$fileMenu">
                        <div class="group cursor-context-menu rounded-xl border border-gray-200 bg-white p-4 transition-all hover:border-brand-300 hover:shadow-theme-sm dark:border-gray-800 dark:bg-gray-900 dark:hover:border-brand-500/40">
                            <div class="mb-3 flex h-10 w-10 items-center justify-center rounded-lg {{ $file['color'] }}">
                                <x-dynamic-component :component="'lucide-' . $file['icon']" class="h-5 w-5" />
                            </div>
                            <p class="truncate text-sm font-semibold text-gray-800 dark:text-white/90">{{ $file['name'] }}</p>
                            <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">{{ $file['meta'] }}</p>
                        </div>
                    </x-base.context-menu>
                @endforeach
            </div>
        </x-shared.component-card>

        <x-shared.component-card title="Interactive Canvas Zone" desc="Haz clic derecho en cualquier punto del área punteada">
            <x-base.context-menu :items="$fileMenu">
                <div class="flex h-48 cursor-context-menu flex-col items-center justify-center rounded-xl border-2 border-dashed border-gray-300 bg-gray-50/70 text-center dark:border-gray-700 dark:bg-white/[0.02]">
                    <x-lucide-mouse-pointer-click class="mb-2 h-7 w-7 text-brand-500" />
                    <p class="text-sm font-medium text-gray-700 dark:text-gray-200">Clic derecho aquí para desplegar el Context Menu</p>
                    <p class="mt-1 text-xs text-gray-400">Soporta atajos visuales, separadores, iconos y acciones destructivas</p>
                </div>
            </x-base.context-menu>
        </x-shared.component-card>
    </div>
</x-layouts.admin>
