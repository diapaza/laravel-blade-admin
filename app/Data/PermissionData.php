<?php

namespace App\Data;

class PermissionData
{
    /**
     * @return array{source: array<int, array<string, string>>, target: array<int, array<string, string>>}
     */
    public static function rolePermissions(): array
    {
        return [
            'source' => [
                ['id' => 'p1', 'name' => 'users.view', 'module' => 'Usuarios'],
                ['id' => 'p2', 'name' => 'users.edit', 'module' => 'Usuarios'],
                ['id' => 'p3', 'name' => 'inventory.manage', 'module' => 'Almacén TI'],
                ['id' => 'p4', 'name' => 'reports.export', 'module' => 'Reportes'],
                ['id' => 'p5', 'name' => 'settings.update', 'module' => 'Sistema'],
            ],
            'target' => [
                ['id' => 'p6', 'name' => 'dashboard.view', 'module' => 'General'],
            ],
        ];
    }
}
