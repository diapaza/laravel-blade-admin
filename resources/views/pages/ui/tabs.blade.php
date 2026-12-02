<x-layouts.admin title="Tabs">
    <x-shared.page-breadcrumb pageTitle="Tabs" />

    <div class="space-y-6">
        <div class="grid grid-cols-1 gap-6 lg:grid-cols-2">
            <x-shared.component-card title="Basic">
                <x-demos.tabs.basic-tabs />
            </x-shared.component-card>

            <x-shared.component-card title="Dynamic">
                <x-demos.tabs.dynamic-tabs />
            </x-shared.component-card>

            <x-shared.component-card title="Pills, Icons, Badges & Disabled">
                <x-demos.tabs.pills-tabs />
            </x-shared.component-card>

            <x-shared.component-card title="Vertical Orientation">
                <x-demos.tabs.vertical-tabs />
            </x-shared.component-card>
        </div>

        <x-shared.component-card title="Workspace Settings" desc="Manage general preferences, notifications, and security.">
            <x-shared.settings-tabs-card />
        </x-shared.component-card>
    </div>
</x-layouts.admin>
