<x-layouts.admin title="Badges">
    <x-shared.page-breadcrumb pageTitle="Badges" />

    <div class="space-y-6">
        <x-shared.component-card title="With Light Background">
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

        <x-shared.component-card title="With Solid Background">
            <div class="flex flex-wrap items-center gap-3">
                <x-base.badge variant="solid" color="primary">Primary</x-base.badge>
                <x-base.badge variant="solid" color="success">Success</x-base.badge>
                <x-base.badge variant="solid" color="error">Error</x-base.badge>
                <x-base.badge variant="solid" color="warning">Warning</x-base.badge>
                <x-base.badge variant="solid" color="info">Info</x-base.badge>
                <x-base.badge variant="solid" color="dark">Dark</x-base.badge>
            </div>
        </x-shared.component-card>

        <x-shared.component-card title="With Icons & Sizes">
            <div class="flex flex-wrap items-center gap-3">
                <x-base.badge color="primary" size="sm"><x-lucide-sparkles class="h-3 w-3" /> New</x-base.badge>
                <x-base.badge color="success"><x-lucide-check-circle-2 class="h-3.5 w-3.5" /> Verified</x-base.badge>
                <x-base.badge color="warning"><x-lucide-clock class="h-3.5 w-3.5" /> Pending</x-base.badge>
                <x-base.badge color="error"><x-lucide-alert-circle class="h-3.5 w-3.5" /> Failed</x-base.badge>
                <x-base.badge variant="solid" color="info"><x-lucide-shield-check class="h-3.5 w-3.5" /> Protected</x-base.badge>
            </div>
        </x-shared.component-card>
    </div>
</x-layouts.admin>
