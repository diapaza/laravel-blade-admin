<div class="flex flex-col gap-4 lg:flex-row lg:items-stretch">
    <!-- Source -->
    <div class="flex-1 overflow-hidden rounded-xl border border-gray-200 bg-white dark:border-gray-800 dark:bg-gray-900/50">
        <div class="flex items-center justify-between border-b border-gray-100 bg-gray-50/80 px-4 py-3 dark:border-gray-800 dark:bg-white/[0.02]">
            <span class="text-sm font-semibold text-gray-800 dark:text-white/90">Permisos disponibles</span>
            <x-base.badge color="light" size="sm">{{ count($filteredSource) }}</x-base.badge>
        </div>
        <div class="border-b border-gray-100 p-2.5 dark:border-gray-800">
            <x-base.input wire:model.live.debounce.200ms="sourceFilter" placeholder="Filtrar disponibles..." class="h-9 text-xs" />
        </div>
        <ul class="h-64 space-y-1 overflow-y-auto p-2">
            @forelse ($filteredSource as $item)
                <li
                    wire:key="src-{{ $item['id'] }}"
                    wire:click="moveToTarget('{{ $item['id'] }}')"
                    class="flex cursor-pointer items-center justify-between rounded-lg px-3 py-2 text-sm hover:bg-brand-50 dark:hover:bg-brand-500/15"
                >
                    <span class="font-mono text-xs text-gray-800 dark:text-white/90">{{ $item['name'] }}</span>
                    <x-base.badge color="light" size="sm">{{ $item['module'] }}</x-base.badge>
                </li>
            @empty
                <li class="py-10 text-center text-xs text-gray-400">Sin elementos disponibles</li>
            @endforelse
        </ul>
    </div>

    <!-- Controls -->
    <div class="flex flex-row items-center justify-center gap-2 lg:flex-col">
        <x-base.button size="sm" variant="outline" wire:click="moveAllToTarget" title="Mover todos a asignados">»</x-base.button>
        <x-base.button size="sm" variant="outline" wire:click="moveAllToSource" title="Devolver todos">«</x-base.button>
    </div>

    <!-- Target -->
    <div class="flex-1 overflow-hidden rounded-xl border border-gray-200 bg-white dark:border-gray-800 dark:bg-gray-900/50">
        <div class="flex items-center justify-between border-b border-gray-100 bg-gray-50/80 px-4 py-3 dark:border-gray-800 dark:bg-white/[0.02]">
            <span class="text-sm font-semibold text-gray-800 dark:text-white/90">Permisos asignados</span>
            <x-base.badge color="primary" size="sm">{{ count($filteredTarget) }}</x-base.badge>
        </div>
        <div class="border-b border-gray-100 p-2.5 dark:border-gray-800">
            <x-base.input wire:model.live.debounce.200ms="targetFilter" placeholder="Filtrar asignados..." class="h-9 text-xs" />
        </div>
        <ul class="h-64 space-y-1 overflow-y-auto p-2">
            @forelse ($filteredTarget as $item)
                <li
                    wire:key="tgt-{{ $item['id'] }}"
                    wire:click="moveToSource('{{ $item['id'] }}')"
                    class="flex cursor-pointer items-center justify-between rounded-lg px-3 py-2 text-sm hover:bg-error-50 dark:hover:bg-error-500/15"
                >
                    <span class="font-mono text-xs text-gray-800 dark:text-white/90">{{ $item['name'] }}</span>
                    <x-base.badge color="primary" size="sm">{{ $item['module'] }}</x-base.badge>
                </li>
            @empty
                <li class="py-10 text-center text-xs text-gray-400">Sin permisos asignados</li>
            @endforelse
        </ul>
    </div>
</div>
