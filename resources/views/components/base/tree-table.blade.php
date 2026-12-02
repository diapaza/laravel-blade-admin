@props([
    'nodes' => [],
    'columns' => [],
    'defaultExpanded' => [],
])

@php
    $expanded = collect($defaultExpanded)->mapWithKeys(fn ($key) => [$key => true])->all();
@endphp

<div x-data="{ expanded: @js($expanded) }" {{ $attributes->merge(['class' => 'overflow-hidden rounded-xl border border-gray-200 bg-white dark:border-gray-800 dark:bg-white/[0.03]']) }}>
    <div class="custom-scrollbar max-w-full overflow-x-auto">
        <table class="min-w-full">
            <thead>
                <tr class="border-b border-gray-200 dark:border-gray-700">
                    @foreach ($columns as $column)
                        <th class="px-5 py-3 text-left text-theme-xs font-medium text-gray-500 dark:text-gray-400 sm:px-6" style="@if (! empty($column['width'])) width: {{ $column['width'] }}; @endif">
                            {{ $column['label'] }}
                        </th>
                    @endforeach
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                @foreach ($nodes as $node)
                    <x-base.tree-table-node :node="$node" :columns="$columns" />
                @endforeach
            </tbody>
        </table>
    </div>
</div>
