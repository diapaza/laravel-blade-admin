<x-layouts.admin title="Buttons">
    <x-shared.page-breadcrumb pageTitle="Buttons" />

    <div class="space-y-5 sm:space-y-6">
        <x-shared.component-card title="Primary Button">
            <div class="flex items-center gap-5">
                <x-base.button size="sm">Button Text</x-base.button>
                <x-base.button size="md">Button Text</x-base.button>
            </div>
        </x-shared.component-card>

        <x-shared.component-card title="Primary Button with Left Icon">
            <div class="flex items-center gap-5">
                <x-base.button size="sm"><x-lucide-box class="h-4 w-4" /> Button Text</x-base.button>
                <x-base.button size="md"><x-lucide-box class="h-4 w-4" /> Button Text</x-base.button>
            </div>
        </x-shared.component-card>

        <x-shared.component-card title="Primary Button with Right Icon">
            <div class="flex items-center gap-5">
                <x-base.button size="sm">Button Text <x-lucide-box class="h-4 w-4" /></x-base.button>
                <x-base.button size="md">Button Text <x-lucide-box class="h-4 w-4" /></x-base.button>
            </div>
        </x-shared.component-card>

        <x-shared.component-card title="Primary Button">
            <div class="flex items-center gap-5">
                <x-base.button size="sm" variant="outline">Button Text</x-base.button>
                <x-base.button size="md" variant="outline">Button Text</x-base.button>
            </div>
        </x-shared.component-card>

        <x-shared.component-card title="Primary Button with Left Icon">
            <div class="flex items-center gap-5">
                <x-base.button size="sm" variant="outline"><x-lucide-box class="h-4 w-4" /> Button Text</x-base.button>
                <x-base.button size="md" variant="outline"><x-lucide-box class="h-4 w-4" /> Button Text</x-base.button>
            </div>
        </x-shared.component-card>

        <x-shared.component-card title="Primary Button with Right Icon">
            <div class="flex items-center gap-5">
                <x-base.button size="sm" variant="outline">Button Text <x-lucide-box class="h-4 w-4" /></x-base.button>
                <x-base.button size="md" variant="outline">Button Text <x-lucide-box class="h-4 w-4" /></x-base.button>
            </div>
        </x-shared.component-card>
    </div>
</x-layouts.admin>
