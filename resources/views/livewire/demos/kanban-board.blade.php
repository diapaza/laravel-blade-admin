<div x-data="{ createOpen: false, editOpen: @entangle('editOpen') }" class="space-y-5">
    <!-- Summary Header -->
    <div class="flex flex-col gap-4 rounded-2xl border border-gray-200 bg-white p-4 shadow-theme-sm sm:flex-row sm:items-center sm:justify-between dark:border-gray-800 dark:bg-white/[0.03]">
        <div class="flex items-center gap-3">
            <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-brand-50 text-brand-600 dark:bg-brand-500/15 dark:text-brand-400">
                <x-lucide-columns-3 class="h-5 w-5" />
            </div>
            <div>
                <div class="flex items-center gap-2">
                    <h2 class="text-sm font-semibold text-gray-800 dark:text-white/90">Operaciones TI · Sprint Q4</h2>
                    <x-base.badge color="primary" size="sm">{{ $totalTasks }} tareas</x-base.badge>
                    @if ($criticalCount > 0)
                        <x-base.badge color="error" size="sm">{{ $criticalCount }} críticas</x-base.badge>
                    @endif
                </div>
                <p class="mt-0.5 text-xs text-gray-500 dark:text-gray-400">Arrastra tarjetas entre columnas.</p>
            </div>
        </div>
        <div class="flex items-center gap-4">
            <div class="w-40">
                <x-base.progress-bar :value="$completionPct" color="success" size="sm" label="Progreso" label-position="top" :show-value="true" />
            </div>
            <x-base.button size="sm" @click="createOpen = true">
                <x-lucide-plus class="h-4 w-4" /> Nueva tarea
            </x-base.button>
        </div>
    </div>

    <!-- Filters -->
    <div class="flex flex-wrap items-center gap-3 rounded-xl border border-gray-200 bg-white p-3.5 shadow-theme-sm dark:border-gray-800 dark:bg-white/[0.03]">
        <div class="w-full sm:w-64">
            <x-base.input wire:model.live.debounce.250ms="search" placeholder="Buscar código, título o responsable...">
                <x-slot:prepend><x-lucide-search class="h-4 w-4" /></x-slot:prepend>
            </x-base.input>
        </div>
        <div class="w-44">
            <x-base.select wire:model.live="priorityFilter" placeholder="Prioridad" :options="['Alta', 'Media', 'Baja']" />
        </div>
        <div class="w-44">
            <x-base.select wire:model.live="categoryFilter" placeholder="Categoría" :options="['Infraestructura', 'Seguridad', 'Redes', 'Soporte']" />
        </div>
        @if ($search || $priorityFilter || $categoryFilter)
            <x-base.button size="sm" variant="outline" wire:click="clearFilters">Limpiar</x-base.button>
        @endif
        <span class="ml-auto rounded-full bg-brand-50 px-2.5 py-1 text-[11px] font-medium text-brand-600 dark:bg-brand-500/15 dark:text-brand-400">{{ $filteredCount }} Resultados</span>
    </div>

    <!-- Columns -->
    <div class="grid grid-cols-1 gap-4 md:grid-cols-2 xl:grid-cols-4">
        @foreach ($filteredColumns as $col)
            <div class="flex flex-col overflow-hidden rounded-2xl border border-gray-200 bg-gray-50/90 shadow-2xs dark:border-gray-800 dark:bg-gray-900/50">
                <div class="h-1 w-full" style="background-color: {{ $col['color'] }}"></div>
                <div class="flex flex-1 flex-col p-3.5">
                    <div class="mb-3 flex items-center justify-between">
                        <div class="flex items-center gap-2">
                            <span class="h-2.5 w-2.5 rounded-full" style="background-color: {{ $col['color'] }}"></span>
                            <h4 class="text-sm font-semibold text-gray-800 dark:text-white/90">{{ $col['title'] }}</h4>
                            <span class="rounded-full bg-gray-200/80 px-2 py-0.5 text-[11px] font-semibold text-gray-600 dark:bg-gray-800 dark:text-gray-300">{{ count($col['items']) }}</span>
                        </div>
                        <button type="button" title="Agregar tarea en esta columna" class="rounded p-1 text-gray-400 hover:bg-gray-200/60 hover:text-brand-500 dark:hover:bg-white/5" @click="$wire.set('newColumnId', '{{ $col['id'] }}', true); createOpen = true">
                            <x-lucide-plus class="h-4 w-4" />
                        </button>
                    </div>

                    <div
                        x-data="dndList('kanban', 'data-dnd-item')"
                        data-column-id="{{ $col['id'] }}"
                        class="flex-1 space-y-3 min-h-[150px]"
                    >
                        @forelse ($col['items'] as $card)
                            <div
                                wire:key="card-{{ $card['id'] }}"
                                wire:click="openTask('{{ $card['id'] }}')"
                                data-dnd-item="true"
                                data-id="{{ $card['id'] }}"
                                class="group cursor-grab rounded-xl border border-gray-200 bg-white p-3.5 shadow-2xs transition-all hover:border-brand-300 hover:shadow-theme-sm active:cursor-grabbing dark:border-gray-800 dark:bg-gray-900"
                            >
                                <div class="mb-2 flex items-center justify-between gap-2">
                                    <x-base.badge color="light" size="sm">{{ $card['category'] }}</x-base.badge>
                                    <x-base.badge :color="$card['priority'] === 'Alta' ? 'error' : ($card['priority'] === 'Media' ? 'warning' : 'success')" size="sm">
                                        {{ $card['priority'] }}
                                    </x-base.badge>
                                </div>
                                <p class="text-sm font-semibold text-gray-800 dark:text-white/90">{{ $card['title'] }}</p>
                                <p class="mt-1 line-clamp-2 text-xs text-gray-500 dark:text-gray-400">{{ $card['description'] }}</p>
                                <div class="mt-2.5 flex items-center justify-between text-[11px] text-gray-500 dark:text-gray-400">
                                    <span class="inline-flex items-center gap-1">
                                        <x-lucide-square-check class="h-3.5 w-3.5" />
                                        {{ $card['checklistDone'] }}/{{ $card['checklistTotal'] }}
                                    </span>
                                    <span class="inline-flex items-center gap-1">
                                        <x-lucide-calendar class="h-3.5 w-3.5" />
                                        {{ $card['dueDate'] }}
                                    </span>
                                </div>
                                <div class="mt-3 flex items-center justify-between border-t border-gray-100 pt-2.5 dark:border-gray-800">
                                    <div class="flex items-center gap-2">
                                        <x-base.avatar :src="$card['avatar']" :alt="$card['owner']" size="xsmall" />
                                        <span class="font-mono text-[11px] text-gray-400">{{ $card['code'] }}</span>
                                    </div>
                                    <div class="flex items-center gap-2.5">
                                        <span class="inline-flex items-center gap-1 text-[11px] text-gray-400" title="Comentarios">
                                            <x-lucide-message-square class="h-3.5 w-3.5" />
                                            {{ $card['comments'] }}
                                        </span>
                                        <span class="inline-flex items-center gap-1 text-[11px] text-gray-400" title="Adjuntos">
                                            <x-lucide-paperclip class="h-3.5 w-3.5" />
                                            {{ $card['attachments'] }}
                                        </span>
                                        @if ($col['id'] !== 'done')
                                            <button type="button" title="Mover a Completado" wire:click.stop="moveCard('{{ $card['id'] }}', 'done')" class="rounded p-1 text-gray-400 hover:bg-success-50 hover:text-success-600">
                                                <x-lucide-check class="h-3.5 w-3.5" />
                                            </button>
                                        @endif
                                        <button type="button" title="Eliminar" wire:click.stop="deleteCard('{{ $card['id'] }}')" class="rounded p-1 text-gray-400 hover:bg-error-50 hover:text-error-600">
                                            <x-lucide-trash-2 class="h-3.5 w-3.5" />
                                        </button>
                                    </div>
                                </div>
                            </div>
                        @empty
                            <div class="flex h-24 flex-col items-center justify-center gap-1 rounded-xl border border-dashed border-gray-300 text-xs text-gray-400 dark:border-gray-700">
                                <x-lucide-inbox class="h-4 w-4" />
                                <span>Sin tareas</span>
                            </div>
                        @endforelse
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    <!-- Create Modal -->
    <x-base.modal state="createOpen" title="Nueva Tarea TI">
            <div class="space-y-4">
                <div>
                    <x-base.label label="Título" required />
                    <x-base.input wire:model="newTitle" placeholder="Ej. Revisar UPS Rack Principal" />
                </div>
                <div>
                    <x-base.label label="Descripción" />
                    <x-base.textarea wire:model="newDescription" rows="3" placeholder="Detalles técnicos..." />
                </div>
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <x-base.label label="Prioridad" />
                        <x-base.select wire:model="newPriority" :options="['Alta', 'Media', 'Baja']" />
                    </div>
                    <div>
                        <x-base.label label="Categoría" />
                        <x-base.select wire:model="newCategory" :options="['Infraestructura', 'Seguridad', 'Redes', 'Soporte']" />
                    </div>
                </div>
            </div>
            <x-slot:actions>
                <x-base.button variant="outline" @click="createOpen = false">Cancelar</x-base.button>
                <x-base.button wire:click="addTask" @click="createOpen = false">Crear tarea</x-base.button>
            </x-slot:actions>
        </x-base.modal>

    <x-base.drawer
        state="editOpen"
        side="right"
        :title="$editingCode ?: 'Detalle de Tarea'"
        :subtitle="$editingMeta"
    >
        <div class="space-y-4">
            <div>
                <x-base.label required>Título</x-base.label>
                <x-base.input wire:model="editTitle" />
                @error('editTitle') <p class="mt-1 text-xs text-error-500">{{ $message }}</p> @enderror
            </div>
            <div>
                <x-base.label>Descripción</x-base.label>
                <x-base.textarea wire:model="editDescription" rows="4" />
            </div>
            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                <div>
                    <x-base.label>Prioridad</x-base.label>
                    <x-base.select wire:model="editPriority" :options="['Alta', 'Media', 'Baja']" />
                </div>
                <div>
                    <x-base.label>Categoría</x-base.label>
                    <x-base.select wire:model="editCategory" :options="['Infraestructura', 'Seguridad', 'Redes', 'Soporte']" />
                </div>
            </div>
            <div>
                <x-base.label required>Responsable</x-base.label>
                <x-base.input wire:model="editOwner" />
                @error('editOwner') <p class="mt-1 text-xs text-error-500">{{ $message }}</p> @enderror
            </div>
        </div>

        <x-slot:footer>
            <x-base.button variant="danger" size="sm" wire:click="deleteEditing" class="mr-auto">
                <x-lucide-trash-2 class="h-3.5 w-3.5" /> Eliminar
            </x-base.button>
            <x-base.button variant="outline" @click="editOpen = false">Cancelar</x-base.button>
            <x-base.button wire:click="saveTask">Guardar cambios</x-base.button>
        </x-slot:footer>
    </x-base.drawer>
</div>
