@php
    $devices = [
        ['name' => 'ThinkPad X1 Carbon', 'code' => 'INV-LPT-01', 'status' => 'Disponible', 'zone' => 'Zona A', 'owner' => 'Carlos P.'],
        ['name' => 'Dell PowerEdge R750', 'code' => 'INV-SRV-01', 'status' => 'Asignado', 'zone' => 'Zona B', 'owner' => 'Luis G.'],
        ['name' => 'Cisco Catalyst 48P', 'code' => 'INV-NET-02', 'status' => 'Asignado', 'zone' => 'Zona B', 'owner' => 'Ana T.'],
        ['name' => 'Workstation CAD 3D', 'code' => 'INV-WS-04', 'status' => 'Mantenimiento', 'zone' => 'Zona C', 'owner' => 'María S.'],
        ['name' => 'Dell UltraSharp 27"', 'code' => 'INV-MON-08', 'status' => 'Disponible', 'zone' => 'Zona A', 'owner' => 'Soporte TI'],
        ['name' => 'APC Smart-UPS 3000', 'code' => 'INV-UPS-03', 'status' => 'Asignado', 'zone' => 'Zona B', 'owner' => 'Infraestructura'],
        ['name' => 'MacBook Pro 14"', 'code' => 'INV-LPT-09', 'status' => 'Asignado', 'zone' => 'Zona A', 'owner' => 'Jorge R.'],
        ['name' => 'Synology RackStation', 'code' => 'INV-NAS-02', 'status' => 'Disponible', 'zone' => 'Zona B', 'owner' => 'Backups'],
        ['name' => 'iPad Pro 12.9"', 'code' => 'INV-TAB-06', 'status' => 'Mantenimiento', 'zone' => 'Zona C', 'owner' => 'Diseño'],
        ['name' => 'HP LaserJet Pro', 'code' => 'INV-PRN-11', 'status' => 'Disponible', 'zone' => 'Zona A', 'owner' => 'Administración'],
        ['name' => 'Fortinet FortiGate 60F', 'code' => 'INV-FW-01', 'status' => 'Asignado', 'zone' => 'Zona B', 'owner' => 'Seguridad'],
        ['name' => 'Logitech Rally Bar', 'code' => 'INV-VID-05', 'status' => 'Disponible', 'zone' => 'Zona C', 'owner' => 'Salas'],
    ];

    $groups = [
        ['label' => 'Infraestructura', 'users' => ['/images/user/user-01.jpg', '/images/user/user-02.jpg', '/images/user/user-03.jpg'], 'extra' => 2],
        ['label' => 'Soporte TI', 'users' => ['/images/user/user-04.jpg', '/images/user/user-05.jpg', '/images/user/user-06.jpg'], 'extra' => 2],
        ['label' => 'Innovación', 'users' => ['/images/user/user-07.jpg', '/images/user/user-08.jpg', '/images/user/user-09.jpg'], 'extra' => 3],
    ];

    $gallery = [
        ['src' => '/images/grid-image/image-01.png', 'alt' => 'Office exterior', 'caption' => 'Office exterior'],
        ['src' => '/images/grid-image/image-02.png', 'alt' => 'Interior', 'caption' => 'Interior workspace'],
        ['src' => '/images/grid-image/image-03.png', 'alt' => 'Meeting room', 'caption' => 'Meeting room'],
    ];
@endphp

<x-layouts.admin title="Navigation & Utilities">
    <x-shared.page-breadcrumb pageTitle="Navigation & Utilities" />

    <div class="space-y-6">
        <div class="grid grid-cols-1 gap-6 lg:grid-cols-2">
            <!-- Breadcrumbs -->
            <x-shared.component-card title="Breadcrumbs Multinivel" desc="Navegación jerárquica con soporte de iconos y separadores.">
                <div class="space-y-4">
                    <div class="flex items-center gap-3 rounded-xl border border-gray-200 bg-gray-50/70 px-4 py-3 dark:border-gray-800 dark:bg-white/[0.02]">
                        <x-base.breadcrumb :items="[
                            ['label' => 'Inicio', 'to' => '/', 'icon' => 'home'],
                            ['label' => 'UI Elements', 'to' => '/buttons', 'icon' => 'folder'],
                            ['label' => 'Navigation & Utilities', 'icon' => 'settings'],
                        ]" separator="›" />
                    </div>
                    <x-base.breadcrumb :items="[
                        ['label' => 'Inicio', 'to' => '/'],
                        ['label' => 'Inventario TI', 'to' => '/tables/data'],
                        ['label' => 'Almacén Central'],
                    ]" separator="/" />
                </div>
            </x-shared.component-card>

            <!-- Shortcuts, command palette, split button -->
            <x-shared.component-card title="Atajos, Command Palette y Split Button" desc="Accesos rápidos de teclado y acciones compuestas.">
                <div class="space-y-4">
                    <div class="flex flex-wrap items-center gap-3 rounded-xl border border-gray-200 px-4 py-3 dark:border-gray-800">
                        <x-lucide-search class="h-4 w-4 text-gray-400" />
                        <span class="flex-1 text-sm text-gray-500 dark:text-gray-400">Búsqueda global rápida</span>
                        <span class="inline-flex items-center gap-1">
                            <x-base.kbd>Ctrl</x-base.kbd> + <x-base.kbd>K</x-base.kbd>
                        </span>
                        <x-base.button size="sm" variant="outline" @click="$store.commandPalette.open()">Probar</x-base.button>
                    </div>

                    <div class="flex flex-wrap items-center gap-3">
                        <x-base.split-button label="Exportar CSV" :items="[
                            ['label' => 'Importar CSV', 'icon' => 'upload'],
                            ['label' => 'Programar exportación', 'icon' => 'clock'],
                            ['label' => 'Restablecer', 'icon' => 'rotate-ccw', 'danger' => true],
                        ]" />
                        <x-base.button size="sm" variant="outline" @click="$store.toast.info('Acciones', 'Abre el menú de acciones compuestas.')">Acciones</x-base.button>
                    </div>
                </div>
            </x-shared.component-card>
        </div>

        <!-- Pagination + dual view -->
        <x-shared.component-card title="Paginación Interactiva con Vista Dual y Skeleton" desc="Cambia entre vista de tarjetas o lista, navega páginas reales o simula carga.">
            <div
                x-data="{
                    view: 'grid',
                    loading: false,
                    page: 1,
                    perPage: 6,
                    items: @js($devices),
                    get pages() { return Math.ceil(this.items.length / this.perPage); },
                    get paged() {
                        const start = (this.page - 1) * this.perPage;
                        return this.items.slice(start, start + this.perPage);
                    },
                    get from() { return (this.page - 1) * this.perPage + 1; },
                    get to() { return Math.min(this.page * this.perPage, this.items.length); },
                    next() { this.page = Math.min(this.pages, this.page + 1); },
                    prev() { this.page = Math.max(1, this.page - 1); },
                }"
                class="space-y-5"
            >
                <div class="flex flex-wrap items-center justify-between gap-3">
                    <label class="inline-flex cursor-pointer items-center gap-2.5 text-sm text-gray-600 dark:text-gray-400">
                        <input type="checkbox" x-model="loading" class="h-4 w-4 rounded border-gray-300 text-brand-500" />
                        Simular carga
                    </label>

                    <div class="inline-flex items-center rounded-lg bg-gray-100 p-1 dark:bg-gray-800">
                        <button type="button" @click="view = 'grid'" class="inline-flex items-center gap-1.5 rounded-md px-2.5 py-1 text-xs font-medium" :class="view === 'grid' ? 'bg-white text-gray-900 shadow-theme-xs dark:bg-gray-900 dark:text-white' : 'text-gray-500 dark:text-gray-400'">
                            <x-lucide-layout-grid class="h-3.5 w-3.5" /> Tarjetas
                        </button>
                        <button type="button" @click="view = 'list'" class="inline-flex items-center gap-1.5 rounded-md px-2.5 py-1 text-xs font-medium" :class="view === 'list' ? 'bg-white text-gray-900 shadow-theme-xs dark:bg-gray-900 dark:text-white' : 'text-gray-500 dark:text-gray-400'">
                            <x-lucide-list class="h-3.5 w-3.5" /> Lista
                        </button>
                    </div>
                </div>

                <!-- Skeleton -->
                <div x-show="loading" x-cloak class="grid grid-cols-1 gap-3 sm:grid-cols-2 lg:grid-cols-3">
                    @for ($i = 0; $i < 6; $i++)
                        <div class="rounded-xl border border-gray-200 p-4 dark:border-gray-800">
                            <div class="h-3 w-1/2 animate-pulse rounded bg-gray-200 dark:bg-gray-800"></div>
                            <div class="mt-3 h-2.5 w-3/4 animate-pulse rounded bg-gray-100 dark:bg-gray-800/70"></div>
                            <div class="mt-2 h-2.5 w-2/3 animate-pulse rounded bg-gray-100 dark:bg-gray-800/70"></div>
                        </div>
                    @endfor
                </div>

                <!-- Grid view -->
                <div x-show="!loading && view === 'grid'" class="grid grid-cols-1 gap-3 sm:grid-cols-2 lg:grid-cols-3">
                    <template x-for="item in paged" :key="item.code">
                        <div class="rounded-xl border border-gray-200 p-4 dark:border-gray-800">
                            <div class="flex items-start justify-between gap-2">
                                <div class="flex min-w-0 items-center gap-2">
                                    <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-brand-50 text-brand-600 dark:bg-brand-500/15 dark:text-brand-400">
                                        <x-lucide-monitor class="h-4 w-4" />
                                    </span>
                                    <div class="min-w-0">
                                        <p class="truncate text-sm font-medium text-gray-800 dark:text-white/90" x-text="item.name"></p>
                                        <p class="text-theme-xs text-gray-500 dark:text-gray-400" x-text="item.code"></p>
                                    </div>
                                </div>
                                <span
                                    class="rounded-full px-2 py-0.5 text-[11px] font-medium"
                                    :class="{
                                        'bg-success-50 text-success-700 dark:bg-success-500/15 dark:text-success-500': item.status === 'Disponible',
                                        'bg-brand-50 text-brand-600 dark:bg-brand-500/15 dark:text-brand-400': item.status === 'Asignado',
                                        'bg-warning-50 text-warning-700 dark:bg-warning-500/15 dark:text-warning-400': item.status === 'Mantenimiento',
                                    }"
                                    x-text="item.status"
                                ></span>
                            </div>
                            <div class="mt-3 flex items-center justify-between text-theme-xs text-gray-500 dark:text-gray-400">
                                <span x-text="item.zone"></span>
                                <span x-text="item.owner"></span>
                            </div>
                        </div>
                    </template>
                </div>

                <!-- List view -->
                <div x-show="!loading && view === 'list'" x-cloak class="divide-y divide-gray-100 overflow-hidden rounded-xl border border-gray-200 dark:divide-gray-800 dark:border-gray-800">
                    <template x-for="item in paged" :key="item.code">
                        <div class="flex items-center justify-between gap-3 px-4 py-3">
                            <div class="flex min-w-0 items-center gap-3">
                                <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-gray-100 text-gray-600 dark:bg-gray-800 dark:text-gray-300">
                                    <x-lucide-monitor class="h-4 w-4" />
                                </span>
                                <div class="min-w-0">
                                    <p class="truncate text-sm font-medium text-gray-800 dark:text-white/90" x-text="item.name"></p>
                                    <p class="text-theme-xs text-gray-500 dark:text-gray-400" x-text="item.code + ' · ' + item.zone"></p>
                                </div>
                            </div>
                            <span class="text-xs text-gray-500 dark:text-gray-400" x-text="item.owner"></span>
                        </div>
                    </template>
                </div>

                <div class="flex flex-wrap items-center justify-between gap-3">
                    <p class="text-theme-xs text-gray-500 dark:text-gray-400">
                        Mostrando <span class="font-semibold text-gray-800 dark:text-white/90" x-text="from"></span>–<span class="font-semibold text-gray-800 dark:text-white/90" x-text="to"></span>
                        de <span class="font-semibold text-gray-800 dark:text-white/90" x-text="items.length"></span>
                    </p>

                    <div class="flex items-center gap-1">
                        <button type="button" @click="prev()" :disabled="page === 1" class="rounded-md px-3 py-1 text-sm text-gray-500 hover:bg-gray-100 disabled:cursor-not-allowed disabled:text-gray-300 dark:text-gray-400 dark:hover:bg-white/5">Anterior</button>
                        <template x-for="num in pages" :key="num">
                            <button type="button" @click="page = num" class="min-w-[32px] rounded-md px-3 py-1 text-sm" :class="page === num ? 'bg-brand-500 text-white' : 'text-gray-500 hover:bg-gray-100 dark:text-gray-400 dark:hover:bg-white/5'" x-text="num"></button>
                        </template>
                        <button type="button" @click="next()" :disabled="page === pages" class="rounded-md px-3 py-1 text-sm text-gray-500 hover:bg-gray-100 disabled:cursor-not-allowed disabled:text-gray-300 dark:text-gray-400 dark:hover:bg-white/5">Siguiente</button>
                    </div>
                </div>
            </div>
        </x-shared.component-card>

        <div class="grid grid-cols-1 gap-6 md:grid-cols-2 xl:grid-cols-3">
            <!-- Avatar groups -->
            <x-shared.component-card title="Avatar Groups" desc="Equipos apilados con indicador +N.">
                <div class="space-y-5">
                    @foreach ($groups as $group)
                        <div class="flex items-center justify-between gap-3">
                            <span class="text-sm text-gray-600 dark:text-gray-400">{{ $group['label'] }}</span>
                            <div class="flex -space-x-2">
                                @foreach ($group['users'] as $user)
                                    <img src="{{ $user }}" alt="User" class="h-8 w-8 rounded-full border-2 border-white dark:border-gray-900" />
                                @endforeach
                                <span class="flex h-8 w-8 items-center justify-center rounded-full border-2 border-white bg-gray-100 text-[11px] font-semibold text-gray-600 dark:border-gray-900 dark:bg-gray-800 dark:text-gray-300">+{{ $group['extra'] }}</span>
                            </div>
                        </div>
                    @endforeach
                </div>
            </x-shared.component-card>

            <!-- Copy to clipboard -->
            <x-shared.component-card title="Copy to Clipboard" desc="Copiado rápido con feedback visual.">
                <div class="space-y-3">
                    <div class="flex items-center justify-between gap-2 rounded-xl border border-gray-200 px-3 py-2.5 dark:border-gray-800">
                        <code class="truncate text-xs text-gray-600 dark:text-gray-300">INV-SRV-2026-001</code>
                        <x-base.copy-button text="INV-SRV-2026-001" label="Copiar" />
                    </div>
                    <div class="flex items-center justify-between gap-2 rounded-xl border border-gray-200 px-3 py-2.5 dark:border-gray-800">
                        <code class="truncate text-xs text-gray-600 dark:text-gray-300">ta_live_9f8a7b6c5d4e</code>
                        <x-base.copy-button text="ta_live_9f8a7b6c5d4e" label="Copiar" />
                    </div>
                </div>
            </x-shared.component-card>

            <!-- Lightbox -->
            <x-shared.component-card title="Image Lightbox" desc="Haz clic para abrir vista completa.">
                <x-base.lightbox :images="$gallery">
                    <div class="grid grid-cols-3 gap-2">
                        @foreach ($gallery as $index => $image)
                            <button type="button" class="overflow-hidden rounded-lg" @click="open({{ $index }})">
                                <img src="{{ $image['src'] }}" alt="{{ $image['alt'] }}" class="h-20 w-full object-cover transition hover:opacity-90" />
                            </button>
                        @endforeach
                    </div>
                </x-base.lightbox>
            </x-shared.component-card>
        </div>
    </div>
</x-layouts.admin>
