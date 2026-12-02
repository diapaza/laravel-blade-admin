@props([
    'nodes' => [],
    'mode' => 'basic',
    'showLines' => false,
    'filterable' => false,
    'filterPlaceholder' => 'Search nodes...',
    'defaultExpanded' => [],
    'defaultSelected' => [],
    'treeId' => null,
])

@php
    $expanded = collect($defaultExpanded)->mapWithKeys(fn ($key) => [$key => true])->all();

    $collectLeaves = function ($item) use (&$collectLeaves) {
        $children = $item['children'] ?? [];

        if (empty($children)) {
            return [$item['key']];
        }

        $keys = [];
        foreach ($children as $child) {
            $keys = array_merge($keys, $collectLeaves($child));
        }

        return $keys;
    };

    $collectMeta = function ($items, $ancestors = []) use (&$collectMeta, $collectLeaves) {
        $meta = [];

        foreach ($items as $item) {
            $meta[$item['key']] = [
                'own' => mb_strtolower($item['label']),
                'leaves' => $collectLeaves($item),
                'ancestors' => $ancestors,
            ];

            if (! empty($item['children'])) {
                $meta += $collectMeta($item['children'], array_merge($ancestors, [$item['key']]));
            }
        }

        return $meta;
    };

    $meta = $collectMeta($nodes);
    $allKeys = array_keys($meta);
    $treeId = $treeId ?? 'tree-' . uniqid();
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
        treeId: @js($treeId),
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
        rowSelected(key, hasChildren) {
            return this.isSelected(key) && (this.mode === 'single' || !hasChildren);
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
        get hasResults() {
            const q = this.query.trim().toLowerCase();
            if (!q) return true;
            return Object.values(this.meta).some((node) => node.own.includes(q));
        },
        toggleNode(key, label, badge, hasChildren, icon) {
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
                label,
                badge,
                icon,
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
    x-on:tree-expand-all.window="if ($event.detail && $event.detail.target === treeId) expandAll()"
    x-on:tree-collapse-all.window="if ($event.detail && $event.detail.target === treeId) collapseAll()"
    {{ $attributes->merge(['class' => 'w-full']) }}
    data-tree-id="{{ $treeId }}"
    x-effect="if (query.trim() !== '') { keys.forEach((key) => { expanded[key] = true; }); }"
>
    @isset($toolbar)
        <div class="mb-3">{{ $toolbar }}</div>
    @endisset

    @if ($filterable)
        <div class="relative mb-3">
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

    <ul
        x-show="hasResults"
        role="tree"
        @if ($mode === 'multiple') aria-multiselectable="true" @endif
        class="space-y-0.5 text-sm"
    >
        @foreach ($nodes as $node)
            <x-base.tree-node :node="$node" :mode="$mode" :show-lines="$showLines" />
        @endforeach
    </ul>

    <p x-show="!hasResults" x-cloak class="py-6 text-center text-sm text-gray-400 dark:text-gray-500">
        No matching items found.
    </p>
</div>
