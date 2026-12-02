<x-layouts.admin title="Modal">
    <x-shared.page-breadcrumb pageTitle="Modal" />

    <x-shared.component-card title="Base Modal" desc="Alpine-driven accessible modal with backdrop blur and Escape support">
        <div x-data="{ open: false }" class="flex flex-wrap gap-3">
            <x-base.button @click="open = true">Open Modal</x-base.button>

            <x-base.modal x-model="open" title="Create New Project">
                <div class="space-y-4">
                    <p class="text-sm text-gray-500 dark:text-gray-400">
                        Configure your workspace name and visibility settings.
                    </p>
                    <div>
                        <x-base.label :required="true">Project Name</x-base.label>
                        <x-base.input placeholder="e.g. TailAdmin Blade" />
                    </div>
                </div>
                <x-slot:footer>
                    <x-base.button variant="outline" size="sm" @click="open = false">Cancel</x-base.button>
                    <x-base.button size="sm" @click="open = false; $store.toast.success('Project created', 'Your new project is ready.')">Create</x-base.button>
                </x-slot:footer>
            </x-base.modal>
        </div>
    </x-shared.component-card>
</x-layouts.admin>
