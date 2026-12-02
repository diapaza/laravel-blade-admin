<x-layouts.admin title="Progress">
    <x-shared.page-breadcrumb pageTitle="Progress" />

    <div class="space-y-8">
        <section class="space-y-4">
            <div>
                <h2 class="text-lg font-semibold text-gray-800 dark:text-white/90">ProgressBar</h2>
                <p class="text-sm text-gray-500 dark:text-gray-400">
                    Process status indicator supporting determinate, indeterminate, and striped modes.
                </p>
            </div>

            <x-demos.progress.progress-bar-demo />
        </section>

        <section class="space-y-4">
            <div>
                <h2 class="text-lg font-semibold text-gray-800 dark:text-white/90">ProgressSpinner</h2>
                <p class="text-sm text-gray-500 dark:text-gray-400">
                    Circular process status indicator supporting both determinate and indeterminate modes.
                </p>
            </div>

            <x-demos.progress.progress-spinner-demo />
        </section>
    </div>
</x-layouts.admin>
