<div class="space-y-4">
    <div class="flex flex-wrap items-center justify-between gap-3">
        <div class="flex flex-wrap items-center gap-3">
            <div class="w-64">
                <x-base.input wire:model.live.debounce.250ms="search" placeholder="Buscar equipo, código o responsable...">
                    <x-slot:prepend><x-lucide-search class="h-4 w-4" /></x-slot:prepend>
                </x-base.input>
            </div>
            <div class="w-44">
                <x-base.select wire:model.live="statusFilter" placeholder="Todos los estados" :options="['Disponible', 'Asignado', 'Mantenimiento']" />
            </div>
        </div>
        <x-base.badge color="primary" size="sm">{{ $total }} registros</x-base.badge>
    </div>

    <div class="overflow-x-auto rounded-xl border border-gray-200 dark:border-gray-800">
        <table class="w-full text-left text-sm">
            <thead class="border-b border-gray-200 bg-gray-50 text-xs uppercase text-gray-500 dark:border-gray-800 dark:bg-white/[0.02] dark:text-gray-400">
                <tr>
                    <th class="cursor-pointer px-4 py-3" wire:click="sortBy('code')">Código</th>
                    <th class="cursor-pointer px-4 py-3" wire:click="sortBy('name')">Equipo</th>
                    <th class="px-4 py-3">Categoría</th>
                    <th class="px-4 py-3">Zona</th>
                    <th class="px-4 py-3">Responsable</th>
                    <th class="px-4 py-3">Estado</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100 dark:divide-gray-800">
                @forelse ($items as $row)
                    <tr class="hover:bg-gray-50/70 dark:hover:bg-white/[0.02]">
                        <td class="px-4 py-3 font-mono text-xs text-gray-500">{{ $row['code'] }}</td>
                        <td class="px-4 py-3 font-medium text-gray-800 dark:text-white/90">{{ $row['name'] }}</td>
                        <td class="px-4 py-3 text-gray-600 dark:text-gray-400">{{ $row['category'] }}</td>
                        <td class="px-4 py-3 text-gray-600 dark:text-gray-400">{{ $row['zone'] }}</td>
                        <td class="px-4 py-3 text-gray-600 dark:text-gray-400">{{ $row['owner'] }}</td>
                        <td class="px-4 py-3">
                            <x-base.badge :color="$row['status'] === 'Disponible' ? 'success' : ($row['status'] === 'Mantenimiento' ? 'warning' : 'primary')" size="sm">
                                {{ $row['status'] }}
                            </x-base.badge>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="px-4 py-8 text-center text-gray-400">No se encontraron resultados.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="flex items-center justify-between text-sm">
        <span class="text-xs text-gray-500">Página {{ $page }} de {{ $totalPages }}</span>
        <div class="flex gap-2">
            <x-base.button size="sm" variant="outline" wire:click="$set('page', {{ max(1, $page - 1) }})" :disabled="$page <= 1">Anterior</x-base.button>
            <x-base.button size="sm" variant="outline" wire:click="$set('page', {{ min($totalPages, $page + 1) }})" :disabled="$page >= $totalPages">Siguiente</x-base.button>
        </div>
    </div>
</div>
