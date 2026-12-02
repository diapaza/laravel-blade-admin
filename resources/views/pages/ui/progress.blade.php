<x-layouts.admin title="Progress & Meter">
    <x-shared.page-breadcrumb pageTitle="Progress & Meter" />

    <div class="space-y-6">
        <x-shared.component-card title="Progress Bars" desc="Semantic colors and sizes">
            <div class="space-y-4">
                <x-base.progress-bar :value="78" color="brand" label="Deployment Progress" :showValue="true" />
                <x-base.progress-bar :value="92" color="success" label="Test Coverage" :showValue="true" />
                <x-base.progress-bar :value="58" color="warning" label="Memory Quota" :showValue="true" />
                <x-base.progress-bar :value="34" color="error" label="Error Budget Remaining" :showValue="true" />
            </div>
        </x-shared.component-card>

        <x-shared.component-card title="Skeleton Loaders" desc="Content placeholder skeletons">
            <x-shared.table-skeleton :rows="3" :columns="4" />
        </x-shared.component-card>
    </div>
</x-layouts.admin>
