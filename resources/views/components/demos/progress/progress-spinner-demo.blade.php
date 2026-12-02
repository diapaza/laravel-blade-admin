<div class="space-y-6">
    <div class="grid grid-cols-1 gap-6 lg:grid-cols-2">
        <x-shared.component-card title="Indeterminate Sizes & Colors">
            <div class="flex flex-wrap items-center justify-around gap-6 py-2">
                <x-base.progress-spinner size="sm" color="primary" label="Small" />
                <x-base.progress-spinner size="md" color="info" label="Medium" />
                <x-base.progress-spinner size="lg" color="success" label="Large" />
                <x-base.progress-spinner size="xl" color="warning" label="XL" />
            </div>
        </x-shared.component-card>

        <x-shared.component-card title="Determinate Mode">
            <div class="flex flex-wrap items-center justify-around gap-6 py-2">
                <x-base.progress-spinner mode="determinate" :value="25" size="lg" color="error" label="25%" />
                <x-base.progress-spinner mode="determinate" :value="50" size="lg" color="warning" label="50%" />
                <x-base.progress-spinner mode="determinate" :value="75" size="lg" color="primary" label="75%" />
                <x-base.progress-spinner mode="determinate" :value="100" size="lg" color="success" label="Done" />
            </div>
        </x-shared.component-card>
    </div>

    <x-shared.component-card title="Process Status Composition (Shared)">
        <div
            x-data="{
                progress: 65,
                step(delta) { this.progress = Math.min(100, Math.max(0, this.progress + delta)); },
            }"
            class="space-y-4"
        >
            <div class="grid grid-cols-1 gap-4 lg:grid-cols-2">
                <x-shared.process-status-banner
                    title="Syncing database records..."
                    subtitle="Connecting to remote replica"
                    status="Running"
                    color="primary"
                    mode="indeterminate"
                />

                <div class="rounded-xl border border-gray-200 bg-white p-4 dark:border-gray-800 dark:bg-white/[0.03]">
                    <div class="flex items-center gap-4">
                        <div class="relative flex h-11 w-11 shrink-0 items-center justify-center">
                            <svg class="h-full w-full -rotate-90" viewBox="0 0 48 48" fill="none">
                                <circle cx="24" cy="24" r="22" stroke-width="4" class="stroke-gray-200 dark:stroke-gray-800" />
                                <circle cx="24" cy="24" r="22" stroke-width="4" stroke-linecap="round" :stroke-dasharray="2 * Math.PI * 22" :stroke-dashoffset="2 * Math.PI * 22 * (1 - progress / 100)" class="transition-[stroke-dashoffset] duration-300" :class="progress >= 100 ? 'stroke-success-500' : 'stroke-blue-light-500'" />
                            </svg>
                            <span class="absolute text-[11px] font-semibold text-gray-800 dark:text-white/90" x-text="progress + '%'"></span>
                        </div>

                        <div class="min-w-0 flex-1">
                            <div class="flex flex-wrap items-center justify-between gap-2">
                                <p class="truncate text-sm font-semibold text-gray-800 dark:text-white/90">Generating monthly report</p>
                                <span class="rounded-full px-2.5 py-0.5 text-xs font-medium" :class="progress >= 100 ? 'bg-success-50 text-success-600 dark:bg-success-500/15 dark:text-success-500' : 'bg-blue-light-50 text-blue-light-500 dark:bg-blue-light-500/15 dark:text-blue-light-500'" x-text="progress >= 100 ? 'Completed' : 'In Progress'"></span>
                            </div>
                            <p class="mt-0.5 text-xs text-gray-500 dark:text-gray-400">Exporting 1,240 invoices to PDF</p>

                            <div class="mt-3 h-1.5 w-full overflow-hidden rounded-full bg-gray-100 dark:bg-gray-800">
                                <div class="h-full rounded-full transition-all duration-300" :class="progress >= 100 ? 'bg-success-500' : 'bg-blue-light-500'" :style="`width: ${progress}%`"></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="flex flex-wrap gap-2">
                <x-base.button size="sm" variant="outline" @click="step(-15)">-15%</x-base.button>
                <x-base.button size="sm" variant="outline" @click="step(15)">+15%</x-base.button>
                <x-base.button size="sm" @click="progress = 100">Complete</x-base.button>
                <x-base.button size="sm" variant="outline" @click="progress = 35">Reset</x-base.button>
            </div>
        </div>
    </x-shared.component-card>
</div>
