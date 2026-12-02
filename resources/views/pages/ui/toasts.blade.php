<x-layouts.admin title="Toasts">
    <x-shared.page-breadcrumb pageTitle="Toasts" />

    <div class="space-y-5 sm:space-y-6">
        <x-shared.component-card title="Toast Notifications">
            <div x-data class="flex flex-wrap gap-3">
                <x-base.button @click="$store.toast.success('Operation completed successfully!')">Success Toast</x-base.button>
                <x-base.button variant="danger" @click="$store.toast.error('An error occurred while processing your request.')">Error Toast</x-base.button>
                <x-base.button variant="outline" @click="$store.toast.warning('Please review your input data before submitting.')">Warning Toast</x-base.button>
                <x-base.button variant="secondary" @click="$store.toast.info('A new version is available. Refresh to update.')">Info Toast</x-base.button>
            </div>
        </x-shared.component-card>
    </div>
</x-layouts.admin>
