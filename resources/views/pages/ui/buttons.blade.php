<x-layouts.admin title="Buttons">
    <x-shared.page-breadcrumb pageTitle="Buttons" />

    <div class="space-y-6">
        <x-shared.component-card title="Primary Buttons">
            <div class="flex flex-wrap items-center gap-3">
                <x-base.button size="sm">Button Text</x-base.button>
                <x-base.button size="md">Button Text</x-base.button>
                <x-base.button size="lg">Button Text</x-base.button>
                <x-base.button :disabled="true">Disabled</x-base.button>
            </div>
        </x-shared.component-card>

        <x-shared.component-card title="Primary Buttons with Left & Right Icons">
            <div class="flex flex-wrap items-center gap-3">
                <x-base.button size="sm"><x-lucide-box class="h-4 w-4" /> Create Item</x-base.button>
                <x-base.button size="md"><x-lucide-plus class="h-4 w-4" /> New Project</x-base.button>
                <x-base.button size="md">Continue <x-lucide-arrow-right class="h-4 w-4" /></x-base.button>
            </div>
        </x-shared.component-card>

        <x-shared.component-card title="Outline, Ghost & Danger Variants">
            <div class="flex flex-wrap items-center gap-3">
                <x-base.button variant="outline" size="sm">Outline Sm</x-base.button>
                <x-base.button variant="outline" size="md"><x-lucide-download class="h-4 w-4" /> Export</x-base.button>
                <x-base.button variant="ghost" size="md">Ghost Action</x-base.button>
                <x-base.button variant="danger" size="md"><x-lucide-trash-2 class="h-4 w-4" /> Delete</x-base.button>
            </div>
        </x-shared.component-card>
    </div>
</x-layouts.admin>
