<?php

namespace App\Livewire\Tables;

use Livewire\Component;

class DataTableDemo extends Component
{
    public string $search = '';

    public string $statusFilter = '';

    public string $sortField = 'code';

    public string $sortDirection = 'asc';

    public int $page = 1;

    public int $perPage = 5;

    /** @var array<int, array<string, string>> */
    public array $records = [
        ['code' => 'INV-LPT-01', 'name' => 'ThinkPad X1 Carbon', 'category' => 'Laptop', 'zone' => 'Zona A', 'owner' => 'Carlos Pérez', 'status' => 'Disponible'],
        ['code' => 'INV-SRV-01', 'name' => 'Dell PowerEdge R750', 'category' => 'Servidor', 'zone' => 'Zona B', 'owner' => 'Luis Gómez', 'status' => 'Asignado'],
        ['code' => 'INV-NET-02', 'name' => 'Cisco Catalyst 48P', 'category' => 'Switch', 'zone' => 'Zona B', 'owner' => 'Ana Torres', 'status' => 'Asignado'],
        ['code' => 'INV-WS-04', 'name' => 'Workstation CAD 3D', 'category' => 'Workstation', 'zone' => 'Zona C', 'owner' => 'María Silva', 'status' => 'Mantenimiento'],
        ['code' => 'INV-MON-08', 'name' => 'Dell UltraSharp 27"', 'category' => 'Monitor', 'zone' => 'Zona A', 'owner' => 'Soporte TI', 'status' => 'Disponible'],
        ['code' => 'INV-UPS-03', 'name' => 'APC Smart-UPS 3000', 'category' => 'Energía', 'zone' => 'Zona B', 'owner' => 'Infraestructura', 'status' => 'Asignado'],
        ['code' => 'INV-LPT-09', 'name' => 'MacBook Pro 14 M3', 'category' => 'Laptop', 'zone' => 'Zona A', 'owner' => 'Jorge Ruiz', 'status' => 'Asignado'],
        ['code' => 'INV-NAS-02', 'name' => 'Synology RackStation', 'category' => 'Storage', 'zone' => 'Zona B', 'owner' => 'Backups', 'status' => 'Disponible'],
    ];

    public function sortBy(string $field): void
    {
        if ($this->sortField === $field) {
            $this->sortDirection = $this->sortDirection === 'asc' ? 'desc' : 'asc';
        } else {
            $this->sortField = $field;
            $this->sortDirection = 'asc';
        }
    }

    public function updatedSearch(): void
    {
        $this->page = 1;
    }

    public function updatedStatusFilter(): void
    {
        $this->page = 1;
    }

    public function render()
    {
        $q = mb_strtolower(trim($this->search));
        $filtered = collect($this->records)
            ->filter(fn ($row) => ($q === '' || str_contains(mb_strtolower($row['code'] . ' ' . $row['name'] . ' ' . $row['owner']), $q))
                && ($this->statusFilter === '' || $row['status'] === $this->statusFilter))
            ->sortBy($this->sortField, SORT_NATURAL | SORT_FLAG_CASE, $this->sortDirection === 'desc')
            ->values();

        $total = $filtered->count();
        $totalPages = max(1, (int) ceil($total / $this->perPage));
        $this->page = min($this->page, $totalPages);
        $items = $filtered->slice(($this->page - 1) * $this->perPage, $this->perPage)->values();

        return view('livewire.tables.data-table-demo', [
            'items' => $items,
            'total' => $total,
            'totalPages' => $totalPages,
        ]);
    }
}
