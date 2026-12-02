<?php

namespace App\Livewire\Demos;

use Livewire\Component;

class PickListDemo extends Component
{
    public string $sourceFilter = '';

    public string $targetFilter = '';

    /** @var array<int, array<string, string>> */
    public array $source = [
        ['id' => 'p1', 'name' => 'users.view', 'module' => 'Usuarios'],
        ['id' => 'p2', 'name' => 'users.edit', 'module' => 'Usuarios'],
        ['id' => 'p3', 'name' => 'inventory.manage', 'module' => 'Almacén TI'],
        ['id' => 'p4', 'name' => 'reports.export', 'module' => 'Reportes'],
        ['id' => 'p5', 'name' => 'settings.update', 'module' => 'Sistema'],
    ];

    /** @var array<int, array<string, string>> */
    public array $target = [
        ['id' => 'p6', 'name' => 'dashboard.view', 'module' => 'General'],
    ];

    public function moveToTarget(string $id): void
    {
        foreach ($this->source as $i => $item) {
            if ($item['id'] === $id) {
                $this->target[] = $item;
                array_splice($this->source, $i, 1);
                break;
            }
        }
    }

    public function moveToSource(string $id): void
    {
        foreach ($this->target as $i => $item) {
            if ($item['id'] === $id) {
                $this->source[] = $item;
                array_splice($this->target, $i, 1);
                break;
            }
        }
    }

    public function moveAllToTarget(): void
    {
        $this->target = array_merge($this->target, $this->source);
        $this->source = [];
    }

    public function moveAllToSource(): void
    {
        $this->source = array_merge($this->source, $this->target);
        $this->target = [];
    }

    public function render()
    {
        $sf = mb_strtolower(trim($this->sourceFilter));
        $tf = mb_strtolower(trim($this->targetFilter));

        return view('livewire.demos.pick-list-demo', [
            'filteredSource' => array_values(array_filter($this->source, fn ($i) => $sf === '' || str_contains(mb_strtolower($i['name'] . ' ' . $i['module']), $sf))),
            'filteredTarget' => array_values(array_filter($this->target, fn ($i) => $tf === '' || str_contains(mb_strtolower($i['name'] . ' ' . $i['module']), $tf))),
        ]);
    }
}
