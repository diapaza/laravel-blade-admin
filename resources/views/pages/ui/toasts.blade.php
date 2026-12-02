<x-layouts.admin title="Toasts">
    <x-shared.page-breadcrumb pageTitle="Toasts" />

    <x-shared.component-card title="Global Toast Notifications" desc="Lightweight Alpine store ($store.toast) with auto-dismiss and stacking">
        <div x-data class="flex flex-wrap gap-3">
            <x-base.button @click="$store.toast.success('Saved successfully', 'Your configuration has been persisted.')">
                Success Toast
            </x-base.button>
            <x-base.button variant="outline" @click="$store.toast.info('Sync started', 'Background worker is syncing 124 records.')">
                Info Toast
            </x-base.button>
            <x-base.button variant="outline" @click="$store.toast.warning('Low storage', 'You have used 90% of your allocated disk space.')">
                Warning Toast
            </x-base.button>
            <x-base.button variant="danger" @click="$store.toast.error('Connection failed', 'Could not reach the remote webhook endpoint.')">
                Error Toast
            </x-base.button>
        </div>
    </x-shared.component-card>
</x-layouts.admin>
