<x-layouts.admin title="Dialogs">
    <x-shared.page-breadcrumb pageTitle="Dialogs" />

    <div x-data="{ lastResult: 'None yet', animation: 'bounce' }" class="space-y-6">
        <x-shared.component-card title="SweetAlert Dialogs">
            <div class="flex flex-wrap gap-3">
                <x-base.button
                    @click="$store.dialog.alert({
                        title: 'Saved successfully',
                        description: 'Your changes have been saved.',
                        icon: 'success',
                        animation,
                    }).then((ok) => { lastResult = ok ? 'Success acknowledged' : 'Dismissed'; })"
                >
                    Success
                </x-base.button>

                <x-base.button
                    variant="danger"
                    @click="$store.dialog.alert({
                        title: 'Something went wrong',
                        description: 'The request could not be completed.',
                        icon: 'error',
                        confirmLabel: 'Close',
                        animation,
                    }).then((ok) => { lastResult = ok ? 'Error acknowledged' : 'Dismissed'; })"
                >
                    Error
                </x-base.button>

                <x-base.button
                    variant="outline"
                    @click="$store.dialog.confirm({
                        title: 'Unsaved changes',
                        description: 'Do you want to continue without saving?',
                        icon: 'warning',
                        confirmLabel: 'Continue',
                        cancelLabel: 'Stay',
                        animation,
                    }).then((ok) => { lastResult = ok ? 'Continued' : 'Stayed'; })"
                >
                    Warning
                </x-base.button>

                <x-base.button
                    variant="secondary"
                    @click="$store.dialog.alert({
                        title: 'New version available',
                        description: 'Version 2.4 is ready to install.',
                        icon: 'info',
                        confirmLabel: 'Got it',
                        animation,
                    }).then((ok) => { lastResult = ok ? 'Info acknowledged' : 'Dismissed'; })"
                >
                    Info
                </x-base.button>

                <x-base.button
                    variant="outline"
                    @click="$store.dialog.confirm({
                        title: 'Publish changes?',
                        description: 'The changes will be visible to everyone.',
                        icon: 'question',
                        confirmLabel: 'Yes, publish',
                        cancelLabel: 'Not yet',
                        animation,
                    }).then((ok) => { lastResult = ok ? 'Published' : 'Not published'; })"
                >
                    Question
                </x-base.button>
            </div>
        </x-shared.component-card>

        <x-shared.component-card title="Confirmation & Input">
            <div class="flex flex-wrap gap-3">
                <x-base.button
                    variant="danger"
                    @click="$store.dialog.confirm({
                        title: 'Delete item?',
                        description: 'This action cannot be undone.',
                        icon: 'warning',
                        confirmLabel: 'Delete',
                        destructive: true,
                        animation,
                    }).then((ok) => {
                        lastResult = ok ? 'Deleted' : 'Cancelled';
                        if (ok) $store.toast.success('Item deleted');
                    })"
                >
                    Delete
                </x-base.button>

                <x-base.button
                    variant="secondary"
                    @click="$store.dialog.prompt({
                        title: 'Your name',
                        description: 'We use it to personalize your workspace.',
                        placeholder: 'Enter your name',
                        icon: 'question',
                        animation,
                    }).then((value) => {
                        lastResult = value ? 'Hello, ' + value : 'Cancelled';
                        if (value) $store.toast.success('Hello, ' + value + '!');
                    })"
                >
                    Prompt
                </x-base.button>
            </div>

            <p class="mt-4 text-xs text-gray-500 dark:text-gray-400">
                Last dialog response: <span class="font-semibold text-gray-800 dark:text-white/90" x-text="lastResult"></span>
            </p>
        </x-shared.component-card>

        <x-shared.component-card title="Animated Dialogs">
            <p class="mb-4 text-sm text-gray-500 dark:text-gray-400">
                SweetAlert2 animations are driven from TypeScript and can be combined with any dialog type.
            </p>

            <div class="grid grid-cols-1 gap-4 sm:grid-cols-[220px_1fr] sm:items-end">
                <div>
                    <x-base.label for="dialog-animation">Animation</x-base.label>
                    <x-base.select
                        id="dialog-animation"
                        x-model="animation"
                        :options="[
                            ['value' => 'fade', 'label' => 'Fade'],
                            ['value' => 'bounce', 'label' => 'Bounce'],
                            ['value' => 'slide', 'label' => 'Slide'],
                            ['value' => 'zoom', 'label' => 'Zoom'],
                        ]"
                    />
                </div>

                <div class="flex flex-wrap gap-3">
                    <x-base.button
                        @click="$store.dialog.alert({
                            title: 'Animation preview',
                            description: 'This dialog uses the selected animation.',
                            icon: 'success',
                            confirmLabel: 'Nice!',
                            animation,
                        }).then(() => { lastResult = 'Animation previewed'; })"
                    >
                        Preview animation
                    </x-base.button>

                    <x-base.button
                        variant="outline"
                        @click="$store.dialog.alert({
                            title: 'Auto closing',
                            description: 'This dialog closes after three seconds.',
                            icon: 'info',
                            timer: 3000,
                            animation,
                        }).then(() => { lastResult = 'Auto closed'; })"
                    >
                        Auto close
                    </x-base.button>
                </div>
            </div>
        </x-shared.component-card>
    </div>
</x-layouts.admin>
