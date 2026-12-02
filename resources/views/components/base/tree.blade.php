@props([
    'nodes' => [],
    'mode' => 'basic',
    'showLines' => false,
    'filterable' => false,
    'defaultExpanded' => [],
    'defaultSelected' => [],
])

@php
    $expanded = collect($defaultExpanded)->mapWithKeys(fn ($key) => [$key => true])->all();

    $collectKeys = function ($items) use (&$collectKeys) {
        $keys = [];
        foreach ($items as $item) {
            if (! empty($item['children'])) {
                $keys[] = $item['key'];
                $keys = array_merge($keys, $collectKeys($item['children']));
            }
        }
        return $keys;
    };

    $allKeys = $collectKeys($nodes);
@endphp

<div
    x-data="{
        expanded: @js($expanded),
        selected: @js($mode === 'multiple' ? array_values($defaultSelected) : []),
        single: @js($mode === 'single' ? (array_values($defaultSelected)[0] ?? null) : null),
        query: '',
        keys: @js($allKeys),
        toggleSelect(key) {
            if (this.selected.includes(key)) {
                this.selected = this.selected.filter((item) => item !== key);
            } else {
                this.selected.push(key);
            }
        },
        expandAll() {
            this.keys.forEach((key) => { this.expanded[key] = true; });
        },
        collapseAll() {
            this.keys.forEach((key) => { this.expanded[key] = false; });
        },
    }"
    {{ $attributes->merge(['class' => 'w-full']) }}
    x-effect="if (query.trim() !== '') { keys.forEach((key) => { expanded[key] = true; }); }"
>
    @isset($toolbar)
        <div class="mb-3">{{ $toolbar }}</div>
    @endisset

    @if ($filterable)
        <div class="relative mb-3">
            <x-lucide-search class="pointer-events-none absolute left-3 top-1/2 h-3.5 w-3.5 -translate-y-1/2 text-gray-400" />
            <input
                x-model="query"
                type="text"
                placeholder="Filtrar nodos..."
                class="h-9 w-full rounded-lg border border-gray-200 bg-gray-50 pl-8 pr-3 text-xs text-gray-800 outline-none focus:border-brand-400 dark:border-gray-800 dark:bg-gray-950 dark:text-white"
            />
        </div>
    @endif

    <ul class="space-y-0.5 text-sm">
        @foreach ($nodes as $node)
            <x-base.tree-node :node="$node" :mode="$mode" :show-lines="$showLines" />
        @endforeach
    </ul>
</div>
