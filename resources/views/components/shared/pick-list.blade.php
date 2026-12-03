@props([
    'source' => [],
    'target' => [],
    'sourceHeader' => 'Available',
    'targetHeader' => 'Selected',
    'showCheckboxes' => false,
    'filterable' => false,
])

<div
    x-data="dualPickList(@js(['source' => array_values($source), 'target' => array_values($target)]))"
    {{ $attributes->merge(['class' => 'w-full']) }}
>
    <div class="grid grid-cols-1 items-start gap-4 md:grid-cols-[1fr_auto_1fr]">
        <!-- Source panel -->
        <div
            class="rounded-xl border border-gray-200 bg-gray-50/40 transition-colors dark:border-gray-800 dark:bg-white/[0.01]"
            :class="dragOverSide === 'source' ? 'ring-2 ring-brand-400/50 border-brand-400 dark:border-brand-500' : ''"
            @dragover.prevent="onDragOverList('source')"
            @drop.prevent="onDropOnList('source')"
        >
            <div class="flex items-center justify-between border-b border-gray-200 px-4 py-3 dark:border-gray-800">
                <div class="flex items-center gap-2">
                    <span class="text-sm font-semibold text-gray-800 dark:text-white/90">{{ $sourceHeader }}</span>
                    <span class="inline-flex h-5 min-w-5 items-center justify-center rounded-full bg-white px-1.5 text-[11px] font-medium text-gray-600 shadow-theme-xs dark:bg-gray-800 dark:text-gray-300" x-text="left.length"></span>
                </div>
            </div>

            @if ($filterable)
                <div class="border-b border-gray-200 p-3 dark:border-gray-800">
                    <input x-model="qLeft" type="text" placeholder="Filtrar disponibles..." class="h-9 w-full rounded-lg border border-gray-200 bg-white px-3 text-xs text-gray-800 outline-none focus:border-brand-400 dark:border-gray-800 dark:bg-gray-950 dark:text-white" />
                </div>
            @endif

            <ul class="max-h-72 min-h-[120px] divide-y divide-gray-100 overflow-y-auto p-1.5 custom-scrollbar dark:divide-gray-800">
                <template x-for="item in filteredLeft" :key="item.id">
                    <li
                        draggable="true"
                        :data-picklist-item="item.id"
                        @dragstart="onDragStart('source', item.id, $event)"
                        @dragover.prevent.stop="onDragOverItem('source', item.id, $event)"
                        @drop.prevent.stop="onDropOnItem('source', item.id, $event)"
                        @dragend="onDragEnd()"
                        @click="toggle('left', item.id)"
                        class="flex cursor-grab items-center gap-3 rounded-lg px-2.5 py-2 transition-colors active:cursor-grabbing"
                        :class="[
                            selLeft.includes(item.id) ? 'bg-brand-50 dark:bg-brand-500/10' : 'hover:bg-white dark:hover:bg-white/[0.03]',
                            itemDropClass('source', item.id),
                        ]"
                    >
                        <x-lucide-grip-vertical class="h-4 w-4 shrink-0 text-gray-400 dark:text-gray-500" />
                        <input
                            x-show="{{ $showCheckboxes ? 'true' : 'false' }}"
                            type="checkbox"
                            class="h-4 w-4 shrink-0 rounded border-gray-300 text-brand-500"
                            :checked="selLeft.includes(item.id)"
                            @click.stop="toggle('left', item.id)"
                        />
                        <img x-show="item.image" :src="item.image" :alt="item.name" class="h-10 w-10 shrink-0 rounded-lg object-cover pointer-events-none" />
                        <div class="min-w-0 flex-1">
                            <p class="truncate text-sm font-medium text-gray-800 dark:text-white/90" x-text="item.name"></p>
                            <p class="text-theme-xs text-gray-500 dark:text-gray-400" x-text="item.category"></p>
                        </div>
                        <span x-show="item.price" class="shrink-0 text-sm font-semibold text-gray-800 dark:text-white/90" x-text="item.price"></span>
                    </li>
                </template>
                <li x-show="filteredLeft.length === 0" class="px-3 py-6 text-center text-xs text-gray-400">Sin elementos</li>
            </ul>
        </div>

        <!-- Controls -->
        <div class="flex flex-row items-center justify-center gap-2 py-2 md:flex-col md:py-0">
            <button type="button" title="Mover seleccionados" @click="move('right')" class="flex h-8 w-8 items-center justify-center rounded-lg border border-gray-200 bg-white text-gray-500 hover:bg-gray-50 dark:border-gray-800 dark:bg-gray-900 dark:text-gray-400">
                <x-lucide-chevron-right class="h-4 w-4" />
            </button>
            <button type="button" title="Mover todos" @click="move('right', true)" class="flex h-8 w-8 items-center justify-center rounded-lg border border-gray-200 bg-white text-gray-500 hover:bg-gray-50 dark:border-gray-800 dark:bg-gray-900 dark:text-gray-400">
                <x-lucide-chevrons-right class="h-4 w-4" />
            </button>
            <button type="button" title="Devolver seleccionados" @click="move('left')" class="flex h-8 w-8 items-center justify-center rounded-lg border border-gray-200 bg-white text-gray-500 hover:bg-gray-50 dark:border-gray-800 dark:bg-gray-900 dark:text-gray-400">
                <x-lucide-chevron-left class="h-4 w-4" />
            </button>
            <button type="button" title="Devolver todos" @click="move('left', true)" class="flex h-8 w-8 items-center justify-center rounded-lg border border-gray-200 bg-white text-gray-500 hover:bg-gray-50 dark:border-gray-800 dark:bg-gray-900 dark:text-gray-400">
                <x-lucide-chevrons-left class="h-4 w-4" />
            </button>
        </div>

        <!-- Target panel -->
        <div
            class="rounded-xl border border-gray-200 bg-gray-50/40 transition-colors dark:border-gray-800 dark:bg-white/[0.01]"
            :class="dragOverSide === 'target' ? 'ring-2 ring-brand-400/50 border-brand-400 dark:border-brand-500' : ''"
            @dragover.prevent="onDragOverList('target')"
            @drop.prevent="onDropOnList('target')"
        >
            <div class="flex items-center justify-between border-b border-gray-200 px-4 py-3 dark:border-gray-800">
                <div class="flex items-center gap-2">
                    <span class="text-sm font-semibold text-gray-800 dark:text-white/90">{{ $targetHeader }}</span>
                    <span class="inline-flex h-5 min-w-5 items-center justify-center rounded-full bg-brand-50 px-1.5 text-[11px] font-medium text-brand-600 dark:bg-brand-500/15 dark:text-brand-400" x-text="right.length"></span>
                </div>
            </div>

            @if ($filterable)
                <div class="border-b border-gray-200 p-3 dark:border-gray-800">
                    <input x-model="qRight" type="text" placeholder="Filtrar asignados..." class="h-9 w-full rounded-lg border border-gray-200 bg-white px-3 text-xs text-gray-800 outline-none focus:border-brand-400 dark:border-gray-800 dark:bg-gray-950 dark:text-white" />
                </div>
            @endif

            <ul class="max-h-72 min-h-[120px] divide-y divide-gray-100 overflow-y-auto p-1.5 custom-scrollbar dark:divide-gray-800">
                <template x-for="item in filteredRight" :key="item.id">
                    <li
                        draggable="true"
                        :data-picklist-item="item.id"
                        @dragstart="onDragStart('target', item.id, $event)"
                        @dragover.prevent.stop="onDragOverItem('target', item.id, $event)"
                        @drop.prevent.stop="onDropOnItem('target', item.id, $event)"
                        @dragend="onDragEnd()"
                        @click="toggle('right', item.id)"
                        class="flex cursor-grab items-center gap-3 rounded-lg px-2.5 py-2 transition-colors active:cursor-grabbing"
                        :class="[
                            selRight.includes(item.id) ? 'bg-brand-50 dark:bg-brand-500/10' : 'hover:bg-white dark:hover:bg-white/[0.03]',
                            itemDropClass('target', item.id),
                        ]"
                    >
                        <x-lucide-grip-vertical class="h-4 w-4 shrink-0 text-gray-400 dark:text-gray-500" />
                        <input
                            x-show="{{ $showCheckboxes ? 'true' : 'false' }}"
                            type="checkbox"
                            class="h-4 w-4 shrink-0 rounded border-gray-300 text-brand-500"
                            :checked="selRight.includes(item.id)"
                            @click.stop="toggle('right', item.id)"
                        />
                        <img x-show="item.image" :src="item.image" :alt="item.name" class="h-10 w-10 shrink-0 rounded-lg object-cover pointer-events-none" />
                        <div class="min-w-0 flex-1">
                            <p class="truncate text-sm font-medium text-gray-800 dark:text-white/90" x-text="item.name"></p>
                            <p class="text-theme-xs text-gray-500 dark:text-gray-400" x-text="item.category"></p>
                        </div>
                        <span x-show="item.price" class="shrink-0 text-sm font-semibold text-gray-800 dark:text-white/90" x-text="item.price"></span>
                    </li>
                </template>
                <li x-show="filteredRight.length === 0" class="px-3 py-6 text-center text-xs text-gray-400">Sin elementos</li>
            </ul>
        </div>
    </div>
</div>
