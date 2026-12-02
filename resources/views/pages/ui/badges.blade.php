<x-layouts.admin title="Badges">
    <x-shared.page-breadcrumb pageTitle="Badges" />

    <div class="space-y-6">
        <x-shared.component-card title="Light Variant Badges">
            <div class="flex flex-wrap items-center gap-3">
                <x-base.badge color="primary">Primary</x-base.badge>
                <x-base.badge color="success">Success</x-base.badge>
                <x-base.badge color="error">Error</x-base.badge>
                <x-base.badge color="warning">Warning</x-base.badge>
                <x-base.badge color="info">Info</x-base.badge>
                <x-base.badge color="light">Light</x-base.badge>
                <x-base.badge color="dark">Dark</x-base.badge>
            </div>
        </x-shared.component-card>

        <x-shared.component-card title="Solid Variant Badges">
            <div class="flex flex-wrap items-center gap-3">
                <x-base.badge variant="solid" color="primary">Primary</x-base.badge>
                <x-base.badge variant="solid" color="success">Success</x-base.badge>
                <x-base.badge variant="solid" color="error">Error</x-base.badge>
                <x-base.badge variant="solid" color="warning">Warning</x-base.badge>
                <x-base.badge variant="solid" color="info">Info</x-base.badge>
                <x-base.badge variant="solid" color="dark">Dark</x-base.badge>
            </div>
        </x-shared.component-card>
    </div>
</x-layouts.admin>
