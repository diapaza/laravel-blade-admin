@props([
    'nodes' => [],
    'title' => 'Project File Explorer',
    'description' => 'Shared component composing BaseCard + BaseTree with live filter and controls.',
])

<div
    x-data="{ selected: null }"
    x-on:tree-select="selected = $event.detail"
>
    <x-shared.component-card :title="$title" :desc="$description">
        <x-slot:header>
            <div class="flex items-center gap-2">
                <x-base.button
                    size="sm"
                    variant="outline"
                    @click="window.dispatchEvent(new CustomEvent('tree-expand-all', { detail: { target: 'project-tree' } }))"
                >
                    Expand All
                </x-base.button>
                <x-base.button
                    size="sm"
                    variant="outline"
                    @click="window.dispatchEvent(new CustomEvent('tree-collapse-all', { detail: { target: 'project-tree' } }))"
                >
                    Collapse All
                </x-base.button>
            </div>
        </x-slot:header>

        <div class="grid grid-cols-1 gap-6 lg:grid-cols-3">
            <div class="lg:col-span-2">
                <x-base.tree
                    tree-id="project-tree"
                    :nodes="$nodes"
                    mode="single"
                    filterable
                    show-lines
                    filter-placeholder="Filter project files..."
                    :default-expanded="['src', 'src-components']"
                />
            </div>

            <div class="rounded-xl border border-gray-200 bg-gray-50/70 p-4 dark:border-gray-800 dark:bg-white/[0.02]">
                <p class="text-theme-xs font-semibold uppercase tracking-wide text-gray-400">Selected Item</p>

                <div x-show="selected" x-cloak class="mt-3 space-y-2">
                    <div class="flex items-center gap-2">
                        <x-lucide-folder x-show="selected?.icon === 'folder'" class="h-4 w-4 text-brand-500" />
                        <x-lucide-file-text x-show="selected?.icon !== 'folder'" class="h-4 w-4 text-brand-500" />
                        <span class="text-sm font-semibold text-gray-800 dark:text-white/90" x-text="selected?.label"></span>
                    </div>
                    <p class="text-theme-xs text-gray-500 dark:text-gray-400">
                        Key: <code class="text-brand-500" x-text="selected?.key"></code>
                    </p>
                    <x-base.badge x-show="selected?.badge" color="primary" size="sm">
                        <span x-text="selected?.badge"></span>
                    </x-base.badge>
                </div>

                <p x-show="!selected" class="mt-3 text-sm text-gray-500 dark:text-gray-400">
                    Click any node in the tree to inspect its details.
                </p>
            </div>
        </div>
    </x-shared.component-card>
</div>
