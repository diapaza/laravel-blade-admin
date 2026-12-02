@props([
    'node',
    'columns' => [],
    'depth' => 0,
    'mode' => 'none',
    'striped' => false,
])

@php
    $key = $node['key'];
    $data = $node['data'] ?? [];
    $children = $node['children'] ?? [];
    $hasChildren = count($children) > 0;
    $icon = $node['icon'] ?? null;
@endphp

<tr
    x-show="rowVisible(@js($key))"
    x-cloak
    class="border-t border-gray-100 transition-colors dark:border-gray-800 {{ $striped ? 'odd:bg-gray-50/60 hover:bg-gray-100/70 dark:odd:bg-white/[0.015] dark:hover:bg-white/[0.03]' : 'hover:bg-gray-50 dark:hover:bg-white/[0.02]' }}"
    :class="isSelected(@js($key)) ? 'bg-brand-50/70 dark:bg-brand-500/10' : ''"
    @if ($mode !== 'none') @click="toggleNode(@js($key), {{ $hasChildren ? 'true' : 'false' }})" @endif
>
    @foreach ($columns as $index => $column)
        @php $columnKey = $column['key']; @endphp
        <td class="px-5 py-3.5 text-theme-sm text-gray-600 dark:text-gray-300 sm:px-6 {{ ($column['align'] ?? 'left') === 'right' ? 'text-right' : (($column['align'] ?? 'left') === 'center' ? 'text-center' : 'text-left') }}">
            @if ($index === 0)
                <div class="flex items-center gap-2" style="padding-left: {{ $depth * 22 }}px;">
                    @if ($hasChildren)
                        <button
                            type="button"
                            class="flex h-5 w-5 shrink-0 items-center justify-center rounded text-gray-400 transition-colors hover:bg-gray-200/70 hover:text-gray-700 dark:hover:bg-white/10 dark:hover:text-gray-200"
                            @click.stop="expanded[@js($key)] = !expanded[@js($key)]"
                            :aria-label="expanded[@js($key)] ? 'Collapse row' : 'Expand row'"
                        >
                            <span class="transition-transform duration-200" :class="expanded[@js($key)] ? 'rotate-90' : ''">
                                <x-lucide-chevron-right class="h-4 w-4" />
                            </span>
                        </button>
                    @else
                        <span class="inline-block h-5 w-5 shrink-0"></span>
                    @endif

                    @if ($mode !== 'none')
                        <span
                            class="flex h-4 w-4 shrink-0 items-center justify-center rounded border transition-colors"
                            :class="isSelected(@js($key)) || isIndeterminate(@js($key))
                                ? 'border-brand-500 bg-brand-500 text-white'
                                : 'border-gray-300 bg-transparent dark:border-gray-700'"
                        >
                            <span x-show="isSelected(@js($key))" class="flex items-center justify-center">
                                <x-lucide-check class="h-3 w-3" />
                            </span>
                            <span x-show="isIndeterminate(@js($key))" class="h-0.5 w-2 rounded-full bg-white"></span>
                        </span>
                    @endif

                    @if ($icon)
                        <x-dynamic-component :component="'lucide-' . $icon" class="h-4 w-4 shrink-0 text-gray-500 dark:text-gray-400" />
                    @endif

                    <span class="font-medium text-gray-800 dark:text-white/90">{{ $data[$columnKey] ?? '' }}</span>
                </div>
            @elseif (! empty($column['badge']))
                <x-base.status-badge :status="$data[$columnKey] ?? ''" />
            @else
                {{ $data[$columnKey] ?? '' }}
            @endif
        </td>
    @endforeach
</tr>

@foreach ($children as $child)
    <x-base.tree-table-node
        :node="$child"
        :columns="$columns"
        :depth="$depth + 1"
        :mode="$mode"
        :striped="$striped"
    />
@endforeach
