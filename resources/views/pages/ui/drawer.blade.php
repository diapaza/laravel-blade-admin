<x-layouts.admin title="Drawer">
    <x-shared.page-breadcrumb pageTitle="Drawer" />

    <x-shared.component-card title="Slide-Over Drawer" desc="Right and left slide-over panels">
        <div x-data="{ rightOpen: false, leftOpen: false }" class="flex flex-wrap gap-3">
            <x-base.button @click="rightOpen = true">Open Right Drawer</x-base.button>
            <x-base.button variant="outline" @click="leftOpen = true">Open Left Drawer</x-base.button>

            <x-base.drawer x-model="rightOpen" title="Order Details" side="right">
                <div class="space-y-4 text-sm text-gray-600 dark:text-gray-300">
                    <p>Inspect line items, fulfillment timeline, and shipping metadata without leaving the table view.</p>
                    <x-base.alert variant="info" title="Express Shipping" message="Estimated delivery tomorrow before 14:00." />
                </div>
            </x-base.drawer>

            <x-base.drawer x-model="leftOpen" title="Quick Filters" side="left">
                <div class="space-y-4">
                    <x-base.checkbox label="Only active records" :checked="true" />
                    <x-base.checkbox label="Include archived items" />
                </div>
            </x-base.drawer>
        </div>
    </x-shared.component-card>
</x-layouts.admin>
