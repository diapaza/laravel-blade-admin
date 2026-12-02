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

            <div class="grid grid-cols-1 gap-6 lg:grid-cols-2">
                <x-shared.component-card title="Sizes & Label Positions">
                    <div class="space-y-5">
                        <x-base.progress-bar :value="45" size="sm" :show-value="true" label-position="outside" />
                        <x-base.progress-bar :value="68" size="md" :show-value="true" label-position="top" label="Upload Progress" />
                        <x-base.progress-bar :value="82" size="lg" :show-value="true" label-position="inside" />
                    </div>
                </x-shared.component-card>

                <x-shared.component-card title="Semantic Colors">
                    <div class="space-y-4">
                        <x-base.progress-bar :value="75" color="primary" :show-value="true" />
                        <x-base.progress-bar :value="90" color="success" :show-value="true" />
                        <x-base.progress-bar :value="55" color="warning" :show-value="true" />
                        <x-base.progress-bar :value="35" color="error" :show-value="true" />
                        <x-base.progress-bar :value="60" color="info" :show-value="true" />
                    </div>
                </x-shared.component-card>

                <x-shared.component-card title="Indeterminate & Striped">
                    <div class="space-y-5">
                        <div>
                            <p class="mb-2 text-theme-xs font-medium text-gray-500 dark:text-gray-400">Indeterminate (Primary)</p>
                            <x-base.progress-bar mode="indeterminate" color="primary" size="md" />
                        </div>
                        <div>
                            <p class="mb-2 text-theme-xs font-medium text-gray-500 dark:text-gray-400">Indeterminate (Info)</p>
                            <x-base.progress-bar mode="indeterminate" color="info" size="sm" />
                        </div>
                        <div>
                            <p class="mb-2 text-theme-xs font-medium text-gray-500 dark:text-gray-400">Striped Determinate</p>
                            <x-base.progress-bar :value="72" color="success" size="lg" :striped="true" :show-value="true" label-position="inside" />
                        </div>
                    </div>
                </x-shared.component-card>

                <x-shared.component-card title="Interactive Progress">
                    <div
                        x-data="{
                            value: 40,
                            running: false,
                            timer: null,
                            get color() {
                                if (this.value >= 100) return 'bg-success-500';
                                if (this.value >= 70) return 'bg-brand-500';
                                return 'bg-warning-500';
                            },
                            adjust(delta) {
                                this.value = Math.min(100, Math.max(0, this.value + delta));
                            },
                            toggle() {
                                if (this.running) {
                                    clearInterval(this.timer);
                                    this.running = false;
                                    return;
                                }
                                if (this.value >= 100) this.value = 0;
                                this.running = true;
                                this.timer = setInterval(() => {
                                    if (this.value >= 100) {
                                        clearInterval(this.timer);
                                        this.running = false;
                                        return;
                                    }
                                    this.value = Math.min(100, this.value + 5);
                                }, 200);
                            },
                            reset() {
                                clearInterval(this.timer);
                                this.running = false;
                                this.value = 0;
                            },
                        }"
                        class="space-y-5"
                    >
                        <div>
                            <div class="mb-1.5 flex items-center justify-between text-theme-sm">
                                <span class="font-medium text-gray-700 dark:text-gray-300">Deployment Pipeline</span>
                                <span class="font-medium text-gray-500 dark:text-gray-400" x-text="value + '%'"></span>
                            </div>
                            <div class="relative h-5 w-full overflow-hidden rounded-full bg-gray-100 dark:bg-gray-800">
                                <div class="h-full rounded-full transition-all duration-300" :class="color" :style="`width: ${value}%`"></div>
                            </div>
                        </div>

                        <div class="flex flex-wrap gap-2">
                            <x-base.button size="sm" variant="outline" @click="adjust(-10)">-10%</x-base.button>
                            <x-base.button size="sm" variant="outline" @click="adjust(10)">+10%</x-base.button>
                            <x-base.button size="sm" @click="toggle()">
                                <span x-text="running ? 'Pause' : 'Simulate'">Simulate</span>
                            </x-base.button>
                            <x-base.button size="sm" variant="outline" @click="reset()">Reset</x-base.button>
                        </div>
                    </div>
                </x-shared.component-card>
            </div>
        </section>

        <section class="space-y-4">
            <div>
                <h2 class="text-lg font-semibold text-gray-800 dark:text-white/90">ProgressSpinner</h2>
                <p class="text-sm text-gray-500 dark:text-gray-400">
                    Circular process status indicator supporting both determinate and indeterminate modes.
                </p>
            </div>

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

            <x-shared.component-card title="Process Status Composition">
                <div
                    x-data="{
                        progress: 65,
                        step(delta) { this.progress = Math.min(100, Math.max(0, this.progress + delta)); },
                    }"
                    class="space-y-4"
                >
                    <div class="grid grid-cols-1 gap-4 lg:grid-cols-2">
                        <div class="flex items-center justify-between gap-4 rounded-xl border border-gray-200 bg-white p-4 dark:border-gray-800 dark:bg-white/[0.03]">
                            <div class="flex items-center gap-3">
                                <x-base.progress-spinner size="md" color="primary" :show-value="false" />
                                <div>
                                    <p class="text-sm font-medium text-gray-800 dark:text-white/90">Syncing database records...</p>
                                    <p class="text-xs text-gray-500 dark:text-gray-400">Connecting to remote replica</p>
                                </div>
                            </div>
                            <x-base.badge color="primary" size="sm">Running</x-base.badge>
                        </div>

                        <div class="flex items-center justify-between gap-4 rounded-xl border border-gray-200 bg-white p-4 dark:border-gray-800 dark:bg-white/[0.03]">
                            <div class="flex items-center gap-3">
                                <div class="relative flex h-11 w-11 items-center justify-center">
                                    <svg class="h-full w-full -rotate-90" viewBox="0 0 48 48" fill="none">
                                        <circle cx="24" cy="24" r="22" stroke-width="4" class="stroke-gray-200 dark:stroke-gray-800" />
                                        <circle cx="24" cy="24" r="22" stroke-width="4" stroke-linecap="round" :stroke-dasharray="2 * Math.PI * 22" :stroke-dashoffset="2 * Math.PI * 22 * (1 - progress / 100)" class="transition-[stroke-dashoffset] duration-300" :class="progress >= 100 ? 'stroke-success-500' : 'stroke-blue-light-500'" />
                                    </svg>
                                    <span class="absolute text-[11px] font-semibold text-gray-800 dark:text-white/90" x-text="progress + '%'"></span>
                                </div>
                                <div>
                                    <p class="text-sm font-medium text-gray-800 dark:text-white/90">Generating monthly report</p>
                                    <p class="text-xs text-gray-500 dark:text-gray-400">Exporting 1,240 invoices to PDF</p>
                                </div>
                            </div>
                            <x-base.badge color="info" size="sm">
                                <span x-text="progress >= 100 ? 'Completed' : 'In Progress'">In Progress</span>
                            </x-base.badge>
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
        </section>
    </div>
</x-layouts.admin>
