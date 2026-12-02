<x-layouts.admin title="Buttons">
    <x-shared.page-breadcrumb pageTitle="Buttons" />

    <div class="space-y-6">
        <x-shared.component-card title="Button Variants">
            <div class="flex flex-wrap items-center gap-3">
                <x-base.button variant="primary">Primary</x-base.button>
                <x-base.button variant="outline">Outline</x-base.button>
                <x-base.button variant="ghost">Ghost</x-base.button>
                <x-base.button variant="danger">Danger</x-base.button>
                <x-base.button variant="primary" :disabled="true">Disabled</x-base.button>
            </div>
        </x-shared.component-card>

        <x-shared.component-card title="Sizes & Icons">
            <div class="flex flex-wrap items-center gap-3">
                <x-base.button size="sm"><x-lucide-plus class="h-4 w-4" /> Small</x-base.button>
                <x-base.button size="md"><x-lucide-sparkles class="h-4 w-4" /> Medium</x-base.button>
                <x-base.button size="lg"><x-lucide-rocket class="h-4 w-4" /> Large</x-base.button>
            </div>
        </x-shared.component-card>
    </div>
</x-layouts.admin>
