<div
    x-data="{
        nextId: 4,
        active: 'tab-1',
        tabs: [{ v: 'tab-1', l: 'Tab 1' }, { v: 'tab-2', l: 'Tab 2' }, { v: 'tab-3', l: 'Tab 3' }],
        add() {
            const key = 'tab-' + this.nextId;
            this.tabs.push({ v: key, l: 'Tab ' + this.nextId });
            this.active = key;
            this.nextId++;
        },
        remove() {
            if (this.tabs.length <= 1) return;
            this.tabs = this.tabs.filter((tab) => tab.v !== this.active);
            this.active = this.tabs[0].v;
        },
        get currentLabel() {
            const found = this.tabs.find((tab) => tab.v === this.active);
            return found ? found.l : '';
        },
    }"
>
    <div class="mb-4 flex flex-wrap items-center gap-2">
        <x-base.button size="sm" @click="add()">Add Tab</x-base.button>
        <x-base.button size="sm" variant="outline" ::disabled="tabs.length <= 1" @click="remove()">Remove Active</x-base.button>
    </div>

    <div class="custom-scrollbar overflow-x-auto border-b border-gray-200 dark:border-gray-800">
        <nav class="-mb-px flex gap-4">
            <template x-for="tab in tabs" :key="tab.v">
                <button
                    type="button"
                    @click="active = tab.v"
                    class="whitespace-nowrap border-b-2 px-2 pb-3 text-sm font-medium"
                    :class="active === tab.v ? 'border-brand-500 text-brand-600 dark:text-brand-400' : 'border-transparent text-gray-500 hover:text-gray-700 dark:text-gray-400'"
                    x-text="tab.l"
                ></button>
            </template>
        </nav>
    </div>

    <div class="pt-4">
        <div class="rounded-xl border border-gray-100 bg-gray-50/70 p-4 dark:border-gray-800 dark:bg-white/[0.02]">
            <h4 class="text-sm font-semibold text-gray-800 dark:text-white/90" x-text="currentLabel"></h4>
            <p class="mt-1 text-sm text-gray-600 dark:text-gray-400">
                Content synchronized from the active array item. Add or remove tabs to test live reactivity.
            </p>
        </div>
    </div>
</div>
