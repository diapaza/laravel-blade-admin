<x-layouts.admin title="Navigation & Utilities">
    <x-shared.page-breadcrumb pageTitle="Navigation & Utilities" />

    <div class="grid grid-cols-1 gap-6 lg:grid-cols-2">
        <x-shared.component-card title="Breadcrumbs" desc="Structured trail navigation">
            <x-base.breadcrumb :items="[
                ['label' => 'Home', 'url' => route('dashboard')],
                ['label' => 'UI Elements', 'url' => route('ui.navigation')],
                ['label' => 'Navigation & Utilities'],
            ]" />
        </x-shared.component-card>

        <x-shared.component-card title="Keyboard Shortcuts & Copy Button" desc="Kbd primitives, clipboard utility & Command Palette trigger">
            <div class="flex flex-wrap items-center gap-4">
                <div class="flex items-center gap-1.5 text-sm text-gray-600 dark:text-gray-300">
                    <span>Command Palette:</span>
                    <x-base.kbd>Ctrl</x-base.kbd>
                    <span>+</span>
                    <x-base.kbd>K</x-base.kbd>
                </div>

                <x-base.button variant="outline" size="sm" x-data @click="$store.commandPalette.open()">
                    <x-lucide-search class="h-4 w-4" /> Open Command Palette
                </x-base.button>

                <x-base.copy-button value="composer create-project laravel/laravel" label="Copy Command" />
            </div>
        </x-shared.component-card>
    </div>
</x-layouts.admin>
