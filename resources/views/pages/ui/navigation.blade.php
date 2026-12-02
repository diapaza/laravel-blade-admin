<x-layouts.admin title="Navigation & Utilities">
    <x-shared.page-breadcrumb pageTitle="Navigation & Utilities" />

    <div class="grid grid-cols-1 gap-6 lg:grid-cols-2">
        <x-shared.component-card title="Breadcrumbs" desc="Navegación jerárquica con enlaces activos">
            <div class="space-y-4">
                <x-base.breadcrumb :items="[
                    ['label' => 'Home', 'url' => route('dashboard')],
                    ['label' => 'UI Elements', 'url' => route('ui.navigation')],
                    ['label' => 'Navigation & Utilities'],
                ]" />
                <x-base.divider />
                <x-base.breadcrumb :items="[
                    ['label' => 'Dashboard', 'url' => route('dashboard')],
                    ['label' => 'Projects', 'url' => route('ui.kanban')],
                    ['label' => 'Settings', 'url' => route('configuration')],
                    ['label' => 'Billing'],
                ]" />
            </div>
        </x-shared.component-card>

        <x-shared.component-card title="Segmented Control" desc="Selector de vista compacto con estado reactivo">
            <div class="flex flex-wrap items-center gap-4">
                <x-base.segmented-control :options="[
                    ['value' => 'day', 'label' => 'Day'],
                    ['value' => 'week', 'label' => 'Week'],
                    ['value' => 'month', 'label' => 'Month'],
                    ['value' => 'year', 'label' => 'Year'],
                ]" selected="week" />

                <x-base.segmented-control size="sm" :options="[
                    ['value' => 'list', 'label' => 'List', 'icon' => 'list'],
                    ['value' => 'grid', 'label' => 'Grid', 'icon' => 'layout-grid'],
                ]" selected="grid" />
            </div>
        </x-shared.component-card>

        <x-shared.component-card title="Split Buttons" desc="Botón de acción principal + menú desplegable de acciones secundarias">
            <div class="flex flex-wrap items-center gap-4">
                <x-base.split-button
                    label="Publish"
                    variant="primary"
                    :items="[
                        ['label' => 'Save as Draft', 'icon' => 'file-edit'],
                        ['label' => 'Schedule Release', 'icon' => 'clock'],
                        ['label' => 'Archive', 'icon' => 'archive', 'danger' => true],
                    ]"
                />
                <x-base.split-button
                    label="Export CSV"
                    variant="outline"
                    :items="[
                        ['label' => 'Export Excel (.xlsx)', 'icon' => 'table'],
                        ['label' => 'Export PDF', 'icon' => 'file-text'],
                        ['label' => 'Copy JSON', 'icon' => 'code'],
                    ]"
                />
            </div>
        </x-shared.component-card>

        <x-shared.component-card title="Keyboard Shortcuts, Copy & Command Palette">
            <div class="flex flex-wrap items-center gap-4">
                <div class="flex items-center gap-1.5 text-sm text-gray-600 dark:text-gray-300">
                    <span>Command Palette:</span>
                    <x-base.kbd>Ctrl</x-base.kbd>
                    <span>+</span>
                    <x-base.kbd>K</x-base.kbd>
                </div>

                <x-base.button variant="outline" size="sm" x-data @click="$store.commandPalette.open()">
                    <x-lucide-search class="h-4 w-4" /> Open Command Palette
                </x-base.button>

                <x-base.copy-button value="composer create-project laravel/laravel" label="Copy Command" />
            </div>
        </x-shared.component-card>

        <x-shared.component-card title="Pagination" desc="Paginador interactivo con estados de límite">
            <x-base.pagination :currentPage="2" :totalPages="12" />
        </x-shared.component-card>

        <x-shared.component-card title="Dividers & Loaders" desc="Separadores horizontales, verticales y spinners inline">
            <div class="space-y-4">
                <x-base.divider label="OR CONTINUE WITH" />
                <div class="flex flex-wrap items-center gap-4">
                    <span class="text-sm text-gray-600 dark:text-gray-300">Section A</span>
                    <x-base.vertical-divider />
                    <span class="text-sm text-gray-600 dark:text-gray-300">Section B</span>
                    <x-base.vertical-divider />
                    <x-base.loader size="sm" />
                    <x-base.loader size="md" color="success" />
                    <x-base.loader size="lg" color="gray" />
                </div>
            </div>
        </x-shared.component-card>

        <div class="lg:col-span-2">
            <x-shared.component-card title="Empty State" desc="Estado vacío reutilizable con icono, mensaje y CTA">
                <x-base.empty-state
                    icon="folder-open"
                    title="No deployments yet"
                    description="Create your first production release or import an existing repository to get started."
                >
                    <x-base.button size="sm" x-data @click="$store.toast.success('Deployment started', 'Initializing build pipeline...')">
                        <x-lucide-plus class="h-4 w-4" /> New Deployment
                    </x-base.button>
                    <x-base.button size="sm" variant="outline">View Docs</x-base.button>
                </x-base.empty-state>
            </x-shared.component-card>
        </div>
    </div>
</x-layouts.admin>
