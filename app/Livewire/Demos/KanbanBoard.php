<?php

namespace App\Livewire\Demos;

use Livewire\Component;

class KanbanBoard extends Component
{
    public string $search = '';

    public string $priorityFilter = '';

    public string $categoryFilter = '';

    public string $newTitle = '';

    public string $newDescription = '';

    public string $newPriority = 'Media';

    public string $newCategory = 'Soporte';

    public string $newColumnId = 'todo';

    /** @var array<int, array<string, mixed>> */
    public array $columns = [];

    public function mount(): void
    {
        $this->columns = [
            [
                'id' => 'todo',
                'title' => 'Pendiente',
                'color' => '#64748B',
                'items' => [
                    ['id' => 't1', 'code' => 'TI-101', 'title' => 'Inventario de laptops Zona A', 'description' => 'Verificar códigos QR y estados de asignación.', 'priority' => 'Alta', 'category' => 'Soporte', 'owner' => 'Carlos Pérez', 'avatar' => '/images/user/user-01.jpg', 'dueDate' => 'Hoy'],
                    ['id' => 't2', 'code' => 'TI-104', 'title' => 'Actualizar firmware switches Core', 'description' => 'Ventana de mantenimiento en Rack B2.', 'priority' => 'Media', 'category' => 'Redes', 'owner' => 'Ana Torres', 'avatar' => '/images/user/user-02.jpg', 'dueDate' => '04 Dic'],
                ],
            ],
            [
                'id' => 'in-progress',
                'title' => 'En Progreso',
                'color' => '#465FFF',
                'items' => [
                    ['id' => 't3', 'code' => 'TI-098', 'title' => 'Mantenimiento Servidor R750', 'description' => 'Cambio de disco NVMe y verificación RAID.', 'priority' => 'Alta', 'category' => 'Infraestructura', 'owner' => 'Luis Gómez', 'avatar' => '/images/user/user-03.jpg', 'dueDate' => '02 Dic'],
                ],
            ],
            [
                'id' => 'review',
                'title' => 'En Revisión',
                'color' => '#F59E0B',
                'items' => [
                    ['id' => 't4', 'code' => 'TI-095', 'title' => 'Auditoría de accesos VPN y 2FA', 'description' => 'Revocar credenciales inactivas del trimestre.', 'priority' => 'Baja', 'category' => 'Seguridad', 'owner' => 'María Silva', 'avatar' => '/images/user/user-04.jpg', 'dueDate' => '05 Dic'],
                ],
            ],
            [
                'id' => 'done',
                'title' => 'Completado',
                'color' => '#10B981',
                'items' => [
                    ['id' => 't5', 'code' => 'TI-090', 'title' => 'Backup automático diario validado', 'description' => 'Retención de 30 días verificada.', 'priority' => 'Media', 'category' => 'Infraestructura', 'owner' => 'Sofía Castro', 'avatar' => '/images/user/user-06.jpg', 'dueDate' => '29 Nov'],
                ],
            ],
        ];
    }

    public function addTask(): void
    {
        if (trim($this->newTitle) === '') {
            return;
        }

        $total = collect($this->columns)->sum(fn ($c) => count($c['items']));
        $code = 'TI-' . (107 + $total);

        foreach ($this->columns as &$col) {
            if ($col['id'] === $this->newColumnId) {
                array_unshift($col['items'], [
                    'id' => 't-' . uniqid(),
                    'code' => $code,
                    'title' => trim($this->newTitle),
                    'description' => trim($this->newDescription),
                    'priority' => $this->newPriority,
                    'category' => $this->newCategory,
                    'owner' => 'Equipo TI',
                    'avatar' => '/images/user/user-01.jpg',
                    'dueDate' => now()->format('d M'),
                ]);
                break;
            }
        }

        $this->reset(['newTitle', 'newDescription']);
        $this->dispatch('toast', type: 'success', message: "Tarea {$code} creada.");
    }

    public function moveCard(string $cardId, string $targetColumnId): void
    {
        $moved = null;
        foreach ($this->columns as &$col) {
            foreach ($col['items'] as $idx => $item) {
                if ($item['id'] === $cardId) {
                    $moved = $item;
                    array_splice($col['items'], $idx, 1);
                    break 2;
                }
            }
        }
        if ($moved) {
            foreach ($this->columns as &$col) {
                if ($col['id'] === $targetColumnId) {
                    $col['items'][] = $moved;
                    break;
                }
            }
            $this->dispatch('toast', type: 'info', message: "{$moved['code']} movida correctamente.");
        }
    }

    public function deleteCard(string $cardId): void
    {
        foreach ($this->columns as &$col) {
            $col['items'] = array_values(array_filter($col['items'], fn ($i) => $i['id'] !== $cardId));
        }
        $this->dispatch('toast', type: 'warning', message: 'Tarea eliminada del tablero.');
    }

    public function clearFilters(): void
    {
        $this->reset(['search', 'priorityFilter', 'categoryFilter']);
    }

    public function render()
    {
        $q = mb_strtolower(trim($this->search));
        $filtered = collect($this->columns)->map(function ($col) use ($q) {
            $col['items'] = array_values(array_filter($col['items'], function ($card) use ($q) {
                $matchQ = $q === '' || str_contains(mb_strtolower($card['title'] . ' ' . $card['code'] . ' ' . $card['owner']), $q);
                $matchP = $this->priorityFilter === '' || $card['priority'] === $this->priorityFilter;
                $matchC = $this->categoryFilter === '' || $card['category'] === $this->categoryFilter;

                return $matchQ && $matchP && $matchC;
            }));

            return $col;
        })->all();

        $totalTasks = collect($this->columns)->sum(fn ($c) => count($c['items']));
        $doneCount = count(collect($this->columns)->firstWhere('id', 'done')['items'] ?? []);
        $completionPct = $totalTasks > 0 ? (int) round(($doneCount / $totalTasks) * 100) : 0;

        return view('livewire.demos.kanban-board', [
            'filteredColumns' => $filtered,
            'totalTasks' => $totalTasks,
            'completionPct' => $completionPct,
        ]);
    }
}
