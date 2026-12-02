@props([
    'node',
    'columns' => [],
    'depth' => 0,
    'ancestors' => [],
])

@php
    $key = $node['key'];
    $data = $node['data'] ?? [];
    $children = $node['children'] ?? [];
    $hasChildren = count($children) > 0;
    $icon = $node['icon'] ?? ($hasChildren ? 'folder' : 'file');

    $visible = 'true';
    if (count($ancestors)) {
        $visible = collect($ancestors)->map(fn ($ancestor) => "expanded['{$ancestor}']")->implode(' && ');
    }

    $statusColors = [
        'Synced' => 'success',
        'Updated' => 'info',
        'Pending' => 'warning',
        'Active' => 'success',
        'Hiring' => 'warning',
        'Review' => 'info',
    ];
@endphp

<tr class="border-t border-gray-100 hover:bg-gray-50 dark:border-gray-800 dark:hover:bg-white/[0.02]" x-show="{{ $visible }}" x-cloak>
    @foreach ($columns as $index => $column)
        @php $columnKey = $column['key']; @endphp
        <td class="px-5 py-4 text-theme-sm text-gray-500 dark:text-gray-400 sm:px-6 {{ ($column['align'] ?? '') === 'right' ? 'text-right' : (($column['align'] ?? '') === 'center' ? 'text-center' : '') }}">
            @if ($index === 0)
                <div class="flex items-center gap-2" style="padding-left: {{ $depth * 20 }}px;">
                    @if ($hasChildren)
                        <button type="button" class="flex h-4 w-4 shrink-0 items-center justify-center text-gray-400" @click="expanded['{{ $key }}'] = !expanded['{{ $key }}']">
                            <x-lucide-chevron-right class="h-4 w-4 transition-transform" ::class="expanded['{{ $key }}'] ? 'rotate-90' : ''" />
                        </button>
                    @else
                        <span class="h-4 w-4 shrink-0"></span>
                    @endif

                    <x-dynamic-component :component="'lucide-' . $icon" class="h-4 w-4 shrink-0 {{ $icon === 'folder' ? 'text-warning-500' : 'text-gray-400' }}" />

                    <span class="font-medium text-gray-800 dark:text-white/90">{{ $data[$columnKey] ?? '' }}</span>
                </div>
            @elseif (! empty($column['badge']))
                <x-base.badge :color="$statusColors[$data[$columnKey] ?? ''] ?? 'light'" size="sm">{{ $data[$columnKey] ?? '' }}</x-base.badge>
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
        :ancestors="array_merge($ancestors, [$key])"
    />
@endforeach
