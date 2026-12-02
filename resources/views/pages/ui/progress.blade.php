<x-layouts.admin title="Progress">
    <x-shared.page-breadcrumb pageTitle="Progress" />

    <div class="space-y-6">
        <x-shared.component-card title="Progress Bars" desc="Colores semánticos, etiquetas y porcentajes">
            <div class="space-y-4">
                <x-base.progress-bar :value="78" color="brand" label="Deployment Progress" :showValue="true" />
                <x-base.progress-bar :value="92" color="success" label="Test Coverage" :showValue="true" />
                <x-base.progress-bar :value="58" color="warning" label="Memory Quota" :showValue="true" />
                <x-base.progress-bar :value="34" color="error" label="Error Budget Remaining" :showValue="true" />
            </div>
        </x-shared.component-card>

        <x-shared.component-card title="Progress Spinners" desc="Indicadores circulares determinados e indeterminados">
            <div class="flex flex-wrap items-center gap-8">
                <x-base.progress-spinner :value="25" color="brand" label="Uploading" />
                <x-base.progress-spinner :value="68" color="info" label="Processing" />
                <x-base.progress-spinner :value="94" color="success" label="Completed" />
                <x-base.progress-spinner :value="45" color="warning" label="Quota" />
                <x-base.progress-spinner :value="15" color="error" label="Critical" />
                <x-base.progress-spinner color="brand" label="Indeterminate" />
            </div>
        </x-shared.component-card>

        <x-shared.component-card title="Skeleton Loaders" desc="Placeholders animados para tablas y tarjetas">
            <x-shared.table-skeleton :rows="4" :columns="4" />
        </x-shared.component-card>
    </div>
</x-layouts.admin>
