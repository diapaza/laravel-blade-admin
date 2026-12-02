<x-layouts.admin title="Dialogs">
    <x-shared.page-breadcrumb pageTitle="Dialogs" />

    <x-shared.component-card title="Dialog Notifications">
        <div x-data="{ lastResult: 'None yet' }" class="space-y-4">
            <div class="flex flex-wrap gap-3">
                <x-base.button
                    variant="danger"
                    @click="$store.dialog.confirm({
                        title: 'Delete item?',
                        description: 'This action cannot be undone.',
                        icon: 'warning',
                        confirmLabel: 'Delete',
                        destructive: true,
                    }).then((ok) => {
                        lastResult = ok ? 'Deleted' : 'Cancelled';
                        if (ok) $store.toast.success('Item deleted');
                    })"
                >
                    Delete
                </x-base.button>

                <x-base.button
                    @click="$store.dialog.alert({
                        title: 'Saved',
                        description: 'Changes saved successfully.',
                        icon: 'success',
                    }).then(() => { lastResult = 'Acknowledged'; })"
                >
                    Success
                </x-base.button>

                <x-base.button
                    variant="outline"
                    @click="$store.dialog.confirm({
                        title: 'Continue?',
                        description: 'Proceed with this action?',
                        icon: 'info',
                        confirmLabel: 'Continue',
                    }).then((ok) => {
                        lastResult = ok ? 'Continued' : 'Cancelled';
                        if (ok) $store.toast.success('Action completed');
                    })"
                >
                    Continue
                </x-base.button>

                <x-base.button
                    variant="secondary"
                    @click="$store.dialog.prompt({
                        title: 'Your name',
                        placeholder: 'Enter your name',
                        icon: 'question',
                    }).then((value) => {
                        lastResult = value ? 'Hello, ' + value : 'Cancelled';
                        if (value) $store.toast.success('Hello, ' + value + '!');
                    })"
                >
                    Prompt
                </x-base.button>
            </div>

            <p class="text-xs text-gray-500 dark:text-gray-400">
                Last dialog response: <span class="font-semibold text-gray-800 dark:text-white" x-text="lastResult"></span>
            </p>
        </div>
    </x-shared.component-card>
</x-layouts.admin>
