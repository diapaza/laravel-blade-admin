@props([
    'nodes' => [],
    'columns' => [],
    'title' => 'Organization Structure',
    'description' => 'Shared component composing BaseCard + BaseTreeTable + BaseBadge.',
])

<x-shared.component-card :title="$title" :desc="$description">
    <x-slot:header>
        <div class="flex items-center gap-2">
            <x-base.button
                size="sm"
                variant="outline"
                @click="window.dispatchEvent(new CustomEvent('tree-expand-all', { detail: { target: 'organization-table' } }))"
            >
                Expand All
            </x-base.button>
            <x-base.button
                size="sm"
                variant="outline"
                @click="window.dispatchEvent(new CustomEvent('tree-collapse-all', { detail: { target: 'organization-table' } }))"
            >
                Collapse All
            </x-base.button>
        </div>
    </x-slot:header>

    <x-base.tree-table
        table-id="organization-table"
        :nodes="$nodes"
        :columns="$columns"
        mode="multiple"
        filterable
        striped
        filter-placeholder="Filter departments or leads..."
        :default-expanded="['eng', 'prod']"
    />
</x-shared.component-card>
