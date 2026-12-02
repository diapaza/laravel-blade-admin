<x-layouts.admin title="Tooltips & Popovers">
    <x-shared.page-breadcrumb pageTitle="Tooltips & Popovers" />

    <div class="grid grid-cols-1 gap-6 lg:grid-cols-2">
        <x-shared.component-card title="Tooltips" desc="Hover / focus contextual hints">
            <div class="flex flex-wrap items-center gap-4">
                <x-base.tooltip text="Tooltip on top" position="top">
                    <x-base.button variant="outline" size="sm">Top</x-base.button>
                </x-base.tooltip>
                <x-base.tooltip text="Tooltip on bottom" position="bottom">
                    <x-base.button variant="outline" size="sm">Bottom</x-base.button>
                </x-base.tooltip>
                <x-base.tooltip text="Tooltip on left" position="left">
                    <x-base.button variant="outline" size="sm">Left</x-base.button>
                </x-base.tooltip>
                <x-base.tooltip text="Tooltip on right" position="right">
                    <x-base.button variant="outline" size="sm">Right</x-base.button>
                </x-base.tooltip>
            </div>
        </x-shared.component-card>

        <x-shared.component-card title="Popovers" desc="Rich interactive click popovers">
            <x-base.popover title="Deployment Info">
                <x-slot:trigger>
                    <x-base.button size="sm">Inspect Popover</x-base.button>
                </x-slot:trigger>
                <p class="text-xs text-gray-500 dark:text-gray-400">
                    Deployed commit <code>main@20fef6d</code> to <strong>us-east-1</strong> with zero downtime.
                </p>
            </x-base.popover>
        </x-shared.component-card>
    </div>
</x-layouts.admin>
