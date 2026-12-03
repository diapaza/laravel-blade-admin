@php
    $permissions = \App\Data\PermissionData::rolePermissions();
@endphp

<div
    x-data="pickListWidget(@js($permissions))"
    class="flex flex-col gap-4 lg:flex-row lg:items-stretch"
>
    <!-- Source -->
    <div
        class="flex-1 overflow-hidden rounded-xl border border-gray-200 bg-white transition-colors dark:border-gray-800 dark:bg-gray-900/50"
        :class="dragOverSide === 'source' ? 'ring-2 ring-brand-400/50 border-brand-400 dark:border-brand-500' : ''"
        @dragover.prevent="onDragOverList('source')"
        @drop.prevent="onDropOnList('source')"
    >
        <div class="flex items-center justify-between border-b border-gray-100 bg-gray-50/80 px-4 py-3 dark:border-gray-800 dark:bg-white/[0.02]">
            <span class="text-sm font-semibold text-gray-800 dark:text-white/90">Permisos disponibles</span>
            <x-base.badge color="light" size="sm"><span x-text="filteredSource.length"></span></x-base.badge>
        </div>
        <div class="border-b border-gray-100 p-2.5 dark:border-gray-800">
            <x-base.input x-model="sourceFilter" placeholder="Filtrar disponibles..." class="h-9 text-xs" />
        </div>
        <ul class="h-64 space-y-1 overflow-y-auto p-2">
            <template x-for="item in filteredSource" :key="'src-' + item.id">
                <li
                    draggable="true"
                    :data-permission-item="item.id"
                    @dragstart="onDragStart('source', item.id, $event)"
                    @dragover.prevent.stop="onDragOverItem('source', item.id, $event)"
                    @drop.prevent.stop="onDropOnItem('source', item.id, $event)"
                    @dragend="onDragEnd()"
                    @click="moveToTarget(item.id)"
                    class="flex cursor-grab items-center justify-between gap-2 rounded-lg px-3 py-2 text-sm transition-colors hover:bg-brand-50 active:cursor-grabbing dark:hover:bg-brand-500/15"
                    :class="itemDropClass('source', item.id)"
                >
                    <span class="inline-flex items-center gap-2">
                        <x-lucide-grip-vertical class="h-3.5 w-3.5 shrink-0 text-gray-400 dark:text-gray-500" />
                        <span class="font-mono text-xs text-gray-800 dark:text-white/90" x-text="item.name"></span>
                    </span>
                    <x-base.badge color="light" size="sm"><span x-text="item.module"></span></x-base.badge>
                </li>
            </template>
            <li x-show="filteredSource.length === 0" class="py-10 text-center text-xs text-gray-400">
                Sin elementos disponibles
            </li>
        </ul>
    </div>

    <!-- Controls -->
    <div class="flex flex-row items-center justify-center gap-2 lg:flex-col">
        <x-base.button size="sm" variant="outline" @click="moveAllToTarget()" title="Mover todos a asignados">»</x-base.button>
        <x-base.button size="sm" variant="outline" @click="moveAllToSource()" title="Devolver todos">«</x-base.button>
    </div>

    <!-- Target -->
    <div
        class="flex-1 overflow-hidden rounded-xl border border-gray-200 bg-white transition-colors dark:border-gray-800 dark:bg-gray-900/50"
        :class="dragOverSide === 'target' ? 'ring-2 ring-brand-400/50 border-brand-400 dark:border-brand-500' : ''"
        @dragover.prevent="onDragOverList('target')"
        @drop.prevent="onDropOnList('target')"
    >
        <div class="flex items-center justify-between border-b border-gray-100 bg-gray-50/80 px-4 py-3 dark:border-gray-800 dark:bg-white/[0.02]">
            <span class="text-sm font-semibold text-gray-800 dark:text-white/90">Permisos asignados</span>
            <x-base.badge color="primary" size="sm"><span x-text="filteredTarget.length"></span></x-base.badge>
        </div>
        <div class="border-b border-gray-100 p-2.5 dark:border-gray-800">
            <x-base.input x-model="targetFilter" placeholder="Filtrar asignados..." class="h-9 text-xs" />
        </div>
        <ul class="h-64 space-y-1 overflow-y-auto p-2">
            <template x-for="item in filteredTarget" :key="'tgt-' + item.id">
                <li
                    draggable="true"
                    :data-permission-item="item.id"
                    @dragstart="onDragStart('target', item.id, $event)"
                    @dragover.prevent.stop="onDragOverItem('target', item.id, $event)"
                    @drop.prevent.stop="onDropOnItem('target', item.id, $event)"
                    @dragend="onDragEnd()"
                    @click="moveToSource(item.id)"
                    class="flex cursor-grab items-center justify-between gap-2 rounded-lg px-3 py-2 text-sm transition-colors hover:bg-error-50 active:cursor-grabbing dark:hover:bg-error-500/15"
                    :class="itemDropClass('target', item.id)"
                >
                    <span class="inline-flex items-center gap-2">
                        <x-lucide-grip-vertical class="h-3.5 w-3.5 shrink-0 text-gray-400 dark:text-gray-500" />
                        <span class="font-mono text-xs text-gray-800 dark:text-white/90" x-text="item.name"></span>
                    </span>
                    <x-base.badge color="primary" size="sm"><span x-text="item.module"></span></x-base.badge>
                </li>
            </template>
            <li x-show="filteredTarget.length === 0" class="py-10 text-center text-xs text-gray-400">
                Sin permisos asignados
            </li>
        </ul>
    </div>
</div>
