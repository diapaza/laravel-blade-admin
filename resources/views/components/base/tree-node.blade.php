@props([
    'node',
    'depth' => 0,
    'mode' => 'basic',
    'showLines' => false,
])

@php
    $key = $node['key'];
    $label = $node['label'];
    $children = $node['children'] ?? [];
    $hasChildren = count($children) > 0;
    $icon = $node['icon'] ?? ($hasChildren ? 'folder' : 'file');
    $badge = $node['badge'] ?? null;
    $disabled = $node['disabled'] ?? false;

    $collect = function ($item) use (&$collect) {
        $text = $item['label'];
        foreach ($item['children'] ?? [] as $child) {
            $text .= ' ' . $collect($child);
        }
        return $text;
    };

    $searchText = mb_strtolower($collect($node));
    $indent = 8 + ($depth * 18);
@endphp

<li
    x-show="query === '' || '{{ $searchText }}'.includes(query.toLowerCase())"
    x-cloak
>
    <div
        class="group flex items-center gap-2 rounded-lg py-1.5 pr-2 text-sm transition-colors {{ $disabled ? 'cursor-not-allowed opacity-50' : 'cursor-pointer hover:bg-gray-50 dark:hover:bg-white/[0.03]' }}"
        style="padding-left: {{ $indent }}px;"
        @if ($mode === 'single' && ! $disabled) @click="single = '{{ $key }}'" @endif
        :class="single === '{{ $key }}' ? 'bg-brand-50 text-brand-600 dark:bg-brand-500/15 dark:text-brand-400' : 'text-gray-700 dark:text-gray-300'"
    >
        @if ($hasChildren)
            <button
                type="button"
                class="flex h-4 w-4 shrink-0 items-center justify-center text-gray-400"
                @click.stop="expanded['{{ $key }}'] = !expanded['{{ $key }}']"
            >
                <x-lucide-chevron-right class="h-4 w-4 transition-transform" ::class="expanded['{{ $key }}'] ? 'rotate-90' : ''" />
            </button>
        @else
            <span class="h-4 w-4 shrink-0"></span>
        @endif

        @if ($mode === 'multiple')
            <input
                type="checkbox"
                class="h-4 w-4 rounded border-gray-300 text-brand-500 focus:ring-brand-500/20 dark:border-gray-700 dark:bg-gray-900"
                :checked="selected.includes('{{ $key }}')"
                @change="toggleSelect('{{ $key }}')"
                @click.stop
            />
        @endif

        <x-dynamic-component :component="'lucide-' . $icon" class="h-4 w-4 shrink-0 {{ $icon === 'folder' ? 'text-warning-500' : 'text-gray-400' }}" />

        <span class="min-w-0 flex-1 truncate">{{ $label }}</span>

        @if ($badge !== null)
            <span class="inline-flex h-5 min-w-5 items-center justify-center rounded-full bg-gray-100 px-1.5 text-[11px] font-medium text-gray-600 dark:bg-gray-800 dark:text-gray-300">{{ $badge }}</span>
        @endif
    </div>

    @if ($hasChildren)
        <ul
            x-show="expanded['{{ $key }}']"
            x-cloak
            class="{{ $showLines ? 'ml-4 border-l border-gray-200 pl-1 dark:border-gray-800' : '' }}"
        >
            @foreach ($children as $child)
                <x-base.tree-node :node="$child" :depth="$depth + 1" :mode="$mode" :show-lines="$showLines" />
            @endforeach
        </ul>
    @endif
</li>
