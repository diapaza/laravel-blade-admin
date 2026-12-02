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
