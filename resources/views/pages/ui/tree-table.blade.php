@php
    $orgTree = [
        [
            'id' => 'eng',
            'name' => 'Engineering Division',
            'lead' => 'Elena Vasquez',
            'members' => 42,
            'budget' => '$1.4M',
            'status' => 'Active',
            'color' => 'success',
            'children' => [
                ['id' => 'fe', 'name' => 'Frontend Platform', 'lead' => 'Marco Silva', 'members' => 14, 'budget' => '$480K', 'status' => 'Active', 'color' => 'success'],
                ['id' => 'be', 'name' => 'Core Backend & APIs', 'lead' => 'Lucia Torres', 'members' => 18, 'budget' => '$620K', 'status' => 'Active', 'color' => 'success'],
                ['id' => 'infra', 'name' => 'Cloud & SRE', 'lead' => 'Carlos Ruiz', 'members' => 10, 'budget' => '$300K', 'status' => 'Hiring', 'color' => 'warning'],
            ],
        ],
        [
            'id' => 'prod',
            'name' => 'Product & Design',
            'lead' => 'Sofia Mendoza',
            'members' => 16,
            'budget' => '$540K',
            'status' => 'Active',
            'color' => 'success',
            'children' => [
                ['id' => 'ux', 'name' => 'Design Systems', 'lead' => 'Ana Gomez', 'members' => 7, 'budget' => '$240K', 'status' => 'Active', 'color' => 'success'],
                ['id' => 'pm', 'name' => 'Product Management', 'lead' => 'Diego Paredes', 'members' => 9, 'budget' => '$300K', 'status' => 'Review', 'color' => 'info'],
            ],
        ],
    ];
@endphp

<x-layouts.admin title="TreeTable">
    <x-shared.page-breadcrumb pageTitle="TreeTable" />

    <x-shared.component-card title="Organization TreeTable" desc="Tabla jerárquica expandible con búsqueda en vivo y acciones rápidas">
        <div
            x-data="{
                search: '',
                expanded: { eng: true, prod: true },
                toggle(id) { this.expanded[id] = !this.expanded[id]; },
                expandAll() { this.expanded = { eng: true, prod: true }; },
                collapseAll() { this.expanded = { eng: false, prod: false }; }
            }"
            class="space-y-4"
        >
            <div class="flex flex-wrap items-center justify-between gap-3">
                <div class="w-full sm:w-64">
                    <x-base.input x-model="search" placeholder="Filtrar área o líder..." />
                </div>
                <div class="flex gap-2">
                    <x-base.button size="sm" variant="outline" @click="expandAll()">Expandir todo</x-base.button>
                    <x-base.button size="sm" variant="outline" @click="collapseAll()">Colapsar todo</x-base.button>
                </div>
            </div>

            <div class="overflow-x-auto rounded-xl border border-gray-200 dark:border-gray-800">
                <table class="min-w-full divide-y divide-gray-200 text-left text-sm dark:divide-gray-800">
                    <thead class="bg-gray-50 text-xs font-semibold uppercase tracking-wider text-gray-500 dark:bg-gray-900/50 dark:text-gray-400">
                        <tr>
                            <th class="px-4 py-3">Departamento / Equipo</th>
                            <th class="px-4 py-3">Líder</th>
                            <th class="px-4 py-3 text-center">Miembros</th>
                            <th class="px-4 py-3 text-right">Presupuesto</th>
                            <th class="px-4 py-3 text-right">Estado</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100 bg-white dark:divide-gray-800 dark:bg-gray-900">
                        @foreach ($orgTree as $dept)
                            <tr class="bg-gray-50/50 font-medium dark:bg-white/[0.02]">
                                <td class="px-4 py-3">
                                    <button type="button" @click="toggle('{{ $dept['id'] }}')" class="flex items-center gap-2 text-gray-900 dark:text-white">
                                        <x-lucide-chevron-right class="h-4 w-4 text-gray-400 transition-transform" ::class="expanded['{{ $dept['id'] }}'] ? 'rotate-90' : ''" />
                                        <x-lucide-building-2 class="h-4 w-4 text-brand-500" />
                                        <span>{{ $dept['name'] }}</span>
                                    </button>
                                </td>
                                <td class="px-4 py-3 text-gray-700 dark:text-gray-300">{{ $dept['lead'] }}</td>
                                <td class="px-4 py-3 text-center text-gray-700 dark:text-gray-300">{{ $dept['members'] }}</td>
                                <td class="px-4 py-3 text-right text-gray-900 dark:text-white">{{ $dept['budget'] }}</td>
                                <td class="px-4 py-3 text-right"><x-base.badge :color="$dept['color']">{{ $dept['status'] }}</x-base.badge></td>
                            </tr>
                            @foreach ($dept['children'] as $team)
                                <tr
                                    x-show="expanded['{{ $dept['id'] }}'] && (!search || '{{ strtolower($team['name'] . ' ' . $team['lead']) }}'.includes(search.toLowerCase()))"
                                    class="hover:bg-gray-50/70 dark:hover:bg-white/[0.02]"
                                >
                                    <td class="py-3 pl-12 pr-4 text-gray-700 dark:text-gray-300">
                                        <span class="inline-flex items-center gap-2">
                                            <x-lucide-users class="h-3.5 w-3.5 text-gray-400" />
                                            {{ $team['name'] }}
                                        </span>
                                    </td>
                                    <td class="px-4 py-3 text-gray-600 dark:text-gray-400">{{ $team['lead'] }}</td>
                                    <td class="px-4 py-3 text-center text-gray-600 dark:text-gray-400">{{ $team['members'] }}</td>
                                    <td class="px-4 py-3 text-right font-medium text-gray-800 dark:text-white/90">{{ $team['budget'] }}</td>
                                    <td class="px-4 py-3 text-right"><x-base.badge :color="$team['color']">{{ $team['status'] }}</x-base.badge></td>
                                </tr>
                            @endforeach
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </x-shared.component-card>
</x-layouts.admin>
