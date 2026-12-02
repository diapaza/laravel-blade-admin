@props([
    'nodes' => [],
    'columns' => [],
    'mode' => 'none',
    'filterable' => false,
    'filterPlaceholder' => 'Search...',
    'striped' => false,
    'defaultExpanded' => [],
    'defaultSelected' => [],
    'tableId' => null,
])

@php
    $expanded = collect($defaultExpanded)->mapWithKeys(fn ($key) => [$key => true])->all();

    $collectLeaves = function ($node) use (&$collectLeaves) {
        $children = $node['children'] ?? [];

        if (empty($children)) {
            return [$node['key']];
        }

        $keys = [];
        foreach ($children as $child) {
            $keys = array_merge($keys, $collectLeaves($child));
        }

        return $keys;
    };

    $ownText = function ($node) {
        $values = array_map(
            fn ($value) => is_scalar($value) ? (string) $value : '',
            array_values($node['data'] ?? [])
        );

        return mb_strtolower(implode(' ', $values));
    };

    $collectMeta = function ($items, $ancestors = []) use (&$collectMeta, $collectLeaves, $ownText) {
        $meta = [];

        foreach ($items as $node) {
            $meta[$node['key']] = [
                'own' => $ownText($node),
                'leaves' => $collectLeaves($node),
                'ancestors' => $ancestors,
            ];

            if (! empty($node['children'])) {
                $meta += $collectMeta($node['children'], array_merge($ancestors, [$node['key']]));
            }
        }

        return $meta;
    };

    $meta = $collectMeta($nodes);
    $allKeys = array_keys($meta);
    $tableId = $tableId ?? 'tree-table-' . uniqid();
@endphp

<div
    x-data="{
        mode: @js($mode),
        expanded: @js($expanded),
        selected: @js($mode === 'multiple' ? array_values($defaultSelected) : []),
        single: @js($mode === 'single' ? (array_values($defaultSelected)[0] ?? null) : null),
        query: '',
        keys: @js($allKeys),
        meta: @js($meta),
        tableId: @js($tableId),
        leavesOf(key) {
            return this.meta[key]?.leaves ?? [key];
        },
        isSelected(key) {
            if (this.mode === 'single') return this.single === key;
            if (this.mode !== 'multiple') return false;
            const leaves = this.leavesOf(key);
            return leaves.length > 0 && leaves.every((leaf) => this.selected.includes(leaf));
        },
        isIndeterminate(key) {
            if (this.mode !== 'multiple') return false;
            const leaves = this.leavesOf(key);
            const count = leaves.filter((leaf) => this.selected.includes(leaf)).length;
            return count > 0 && count < leaves.length;
        },
        visible(key) {
            const q = this.query.trim().toLowerCase();
            if (!q) return true;
            const node = this.meta[key];
            if (!node) return true;
            if (node.own.includes(q)) return true;
            if (node.ancestors.some((ancestor) => (this.meta[ancestor]?.own ?? '').includes(q))) return true;
            return node.leaves.some((leaf) => (this.meta[leaf]?.own ?? '').includes(q));
        },
        rowVisible(key) {
            if (!this.visible(key)) return false;
            const node = this.meta[key];
            if (!node) return true;
            return node.ancestors.every((ancestor) => !!this.expanded[ancestor]);
        },
        get hasResults() {
            const q = this.query.trim().toLowerCase();
            if (!q) return true;
            return Object.values(this.meta).some((node) => node.own.includes(q));
        },
        toggleNode(key, hasChildren) {
            if (this.mode === 'single') {
                this.single = this.single === key ? null : key;
            } else if (this.mode === 'multiple') {
                const leaves = this.leavesOf(key);
                const allSelected = leaves.every((leaf) => this.selected.includes(leaf));
                this.selected = allSelected
                    ? this.selected.filter((leaf) => !leaves.includes(leaf))
                    : [...new Set([...this.selected, ...leaves])];
            } else if (hasChildren) {
                this.expanded[key] = !this.expanded[key];
            }

            this.$dispatch('tree-select', {
                key,
                selected: this.isSelected(key),
                indeterminate: this.isIndeterminate(key),
            });
        },
        expandAll() {
            this.keys.forEach((key) => { this.expanded[key] = true; });
        },
        collapseAll() {
            this.keys.forEach((key) => { this.expanded[key] = false; });
        },
    }"
    x-on:tree-expand-all.window="if ($event.detail && $event.detail.target === tableId) expandAll()"
    x-on:tree-collapse-all.window="if ($event.detail && $event.detail.target === tableId) collapseAll()"
    {{ $attributes->merge(['class' => 'w-full']) }}
    data-tree-table-id="{{ $tableId }}"
    x-effect="if (query.trim() !== '') { keys.forEach((key) => { expanded[key] = true; }); }"
>
    @if ($filterable)
        <div class="relative mb-4 max-w-sm">
            <x-lucide-search class="pointer-events-none absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-gray-400" />
            <input
                x-model="query"
                type="text"
                placeholder="{{ $filterPlaceholder }}"
                aria-label="{{ $filterPlaceholder }}"
                class="h-11 w-full rounded-lg border border-gray-300 bg-transparent pl-9 pr-3 text-sm text-gray-800 shadow-theme-xs outline-none focus:border-brand-300 focus:ring-3 focus:ring-brand-500/10 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90"
            />
        </div>
    @endif

    <div class="overflow-hidden rounded-xl border border-gray-200 bg-white dark:border-gray-800 dark:bg-white/[0.03]">
        <div class="custom-scrollbar max-w-full overflow-x-auto">
            <table class="min-w-full">
                <thead>
                    <tr class="border-b border-gray-200 dark:border-gray-700">
                        @foreach ($columns as $column)
                            <th
                                class="px-5 py-3 text-theme-xs font-medium text-gray-500 dark:text-gray-400 sm:px-6 {{ ($column['align'] ?? 'left') === 'right' ? 'text-right' : (($column['align'] ?? 'left') === 'center' ? 'text-center' : 'text-left') }}"
                                style="@if (! empty($column['width'])) width: {{ $column['width'] }}; @endif"
                            >
                                {{ $column['label'] }}
                            </th>
                        @endforeach
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                    @foreach ($nodes as $node)
                        <x-base.tree-table-node
                            :node="$node"
                            :columns="$columns"
                            :mode="$mode"
                            :striped="$striped"
                        />
                    @endforeach

                    <tr x-show="!hasResults" x-cloak>
                        <td colspan="{{ count($columns) }}" class="px-5 py-8 text-center text-theme-sm text-gray-400 dark:text-gray-500">
                            No results found.
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</div>
