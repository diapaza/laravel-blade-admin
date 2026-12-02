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
    $icon = $node['icon'] ?? null;
    $badge = $node['badge'] ?? null;
    $disabled = $node['disabled'] ?? false;
    $indent = 8 + ($depth * 20);
@endphp

<li
    role="treeitem"
    x-show="visible(@js($key))"
    x-cloak
    :aria-selected="isSelected(@js($key))"
    @if ($hasChildren) :aria-expanded="!!expanded[@js($key)]" @endif
>
    <div
        class="group flex items-center gap-2 rounded-lg py-1.5 pr-3 transition-colors select-none {{ $disabled ? 'cursor-not-allowed opacity-45' : 'cursor-pointer' }}"
        style="padding-left: {{ $indent }}px;"
        @if (! $disabled) @click="toggleNode(@js($key), @js($label), @js($badge), {{ $hasChildren ? 'true' : 'false' }}, @js($icon))" @endif
        :class="rowSelected(@js($key), {{ $hasChildren ? 'true' : 'false' }})
            ? 'bg-brand-50 font-medium text-brand-600 dark:bg-brand-500/15 dark:text-brand-400'
            : '{{ $disabled ? 'text-gray-400 dark:text-gray-600' : 'text-gray-700 hover:bg-gray-100 dark:text-gray-300 dark:hover:bg-white/5' }}'"
    >
        @if ($hasChildren)
            <button
                type="button"
                class="flex h-5 w-5 shrink-0 items-center justify-center rounded text-gray-400 transition-colors hover:bg-gray-200/70 hover:text-gray-700 dark:hover:bg-white/10 dark:hover:text-gray-200"
                @click.stop="expanded[@js($key)] = !expanded[@js($key)]"
                :aria-label="expanded[@js($key)] ? 'Collapse' : 'Expand'"
            >
                <span class="transition-transform duration-200" :class="expanded[@js($key)] ? 'rotate-90' : ''">
                    <x-lucide-chevron-right class="h-4 w-4" />
                </span>
            </button>
        @else
            <span class="inline-block h-5 w-5 shrink-0"></span>
        @endif

        <span
            x-show="mode === 'multiple'"
            x-cloak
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

        @if ($icon)
            <span class="shrink-0" x-bind:class="isSelected(@js($key)) ? 'text-brand-500 dark:text-brand-400' : 'text-gray-500 dark:text-gray-400'">
                <x-dynamic-component :component="'lucide-' . $icon" class="h-4 w-4" />
            </span>
        @endif

        <span class="min-w-0 flex-1 truncate">{{ $label }}</span>

        @if ($badge !== null)
            <span class="ml-auto shrink-0 rounded-full bg-gray-100 px-2 py-0.5 text-[11px] font-medium text-gray-600 dark:bg-gray-800 dark:text-gray-400">{{ $badge }}</span>
        @endif
    </div>

    @if ($hasChildren)
        <ul
            x-show="expanded[@js($key)]"
            x-cloak
            role="group"
            class="space-y-0.5 {{ $showLines ? 'relative ml-[18px] border-l border-gray-200 dark:border-gray-800' : '' }}"
        >
            @foreach ($children as $child)
                <x-base.tree-node
                    :node="$child"
                    :depth="$showLines ? 0 : $depth + 1"
                    :mode="$mode"
                    :show-lines="$showLines"
                />
            @endforeach
        </ul>
    @endif
</li>
