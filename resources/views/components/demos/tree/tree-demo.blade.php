@php
    $basicNodes = \App\Data\TreeData::basic();
    $iconNodes = \App\Data\TreeData::icons();
    $disabledNodes = \App\Data\TreeData::disabled();
@endphp

<div class="grid grid-cols-1 gap-6 lg:grid-cols-2">
    <x-shared.component-card title="Basic">
        <x-base.tree
            :nodes="$basicNodes"
            :default-expanded="['docs', 'docs-work']"
        />
    </x-shared.component-card>

    <x-shared.component-card title="With Icons & Guide Lines">
        <x-base.tree :nodes="$iconNodes" :show-lines="true" :default-expanded="['docs', 'docs-work']" />
    </x-shared.component-card>

    <x-shared.component-card title="Multiple Selection & Filter">
        <x-base.tree
            :nodes="$iconNodes"
            mode="multiple"
            :filterable="true"
            :default-expanded="['docs']"
            :default-selected="['docs-work-1']"
        >
            <x-slot:toolbar>
                <div class="flex flex-wrap items-center justify-between gap-2">
                    <span class="text-theme-xs text-gray-500 dark:text-gray-400">
                        Selected: <strong class="text-gray-800 dark:text-white/90" x-text="selected.length">0</strong>
                    </span>
                    <div class="flex gap-2">
                        <x-base.button size="sm" variant="outline" @click="expandAll()">Expand</x-base.button>
                        <x-base.button size="sm" variant="outline" @click="collapseAll()">Collapse</x-base.button>
                    </div>
                </div>
            </x-slot:toolbar>
        </x-base.tree>
    </x-shared.component-card>

    <x-shared.component-card title="Single Selection & Disabled Nodes">
        <x-base.tree
            :nodes="$disabledNodes"
            mode="single"
            :default-expanded="['envs']"
            :default-selected="['env-staging']"
        />
    </x-shared.component-card>
</div>

<x-shared.file-explorer-tree :nodes="\App\Data\TreeData::project()" />
