<x-layouts.admin title="Dialogs">
    <x-shared.page-breadcrumb pageTitle="Dialogs" />

    <x-shared.component-card title="Global Promise Dialogs" desc="Trigger confirm, danger, or info dialogs via Alpine $store.dialog">
        <div x-data="{ lastResult: 'None yet' }" class="space-y-4">
            <div class="flex flex-wrap gap-3">
                <x-base.button
                    @click="$store.dialog.confirm({ title: 'Confirm Action', message: 'Proceed with publishing this release to production?' }).then(ok => { lastResult = ok ? 'Confirmed' : 'Cancelled'; if (ok) $store.toast.success('Published', 'Release is now live.'); })"
                >
                    Confirm Dialog
                </x-base.button>

                <x-base.button
                    variant="danger"
                    @click="$store.dialog.danger({ title: 'Delete Workspace', message: 'This action cannot be undone. All records will be permanently removed.', confirmText: 'Delete Forever' }).then(ok => { lastResult = ok ? 'Deleted' : 'Cancelled'; if (ok) $store.toast.error('Deleted', 'Workspace removed.'); })"
                >
                    Danger Dialog
                </x-base.button>

                <x-base.button
                    variant="outline"
                    @click="$store.dialog.alert({ title: 'Session Notice', message: 'Your API keys were rotated automatically.' }).then(() => { lastResult = 'Acknowledged'; })"
                >
                    Alert Dialog
                </x-base.button>
            </div>

            <p class="text-xs text-gray-500 dark:text-gray-400">
                Last dialog response: <span class="font-semibold text-gray-800 dark:text-white" x-text="lastResult"></span>
            </p>
        </div>
    </x-shared.component-card>
</x-layouts.admin>
