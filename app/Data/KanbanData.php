<?php

namespace App\Data;

class KanbanData
{
    /**
     * @return array<int, array<string, mixed>>
     */
    public static function columns(): array
    {
        return [
            [
                'id' => 'todo',
                'title' => 'Pendiente',
                'color' => '#64748B',
                'items' => [
                    [
                        'id' => 't1',
                        'code' => 'TI-101',
                        'title' => 'Inventario de laptops Zona A',
                        'description' => 'Verificar códigos QR, cargadores y estados de asignación en almacén.',
                        'priority' => 'Alta',
                        'category' => 'Soporte',
                        'owner' => 'Carlos Pérez',
                        'avatar' => '/images/user/user-01.jpg',
                        'dueDate' => 'Hoy',
                        'checklistDone' => 2,
                        'checklistTotal' => 4,
                        'comments' => 3,
                        'attachments' => 2,
                    ],
                    [
                        'id' => 't2',
                        'code' => 'TI-104',
                        'title' => 'Actualizar firmware switches Core',
                        'description' => 'Ventana de mantenimiento programada para Rack B2 con validación de rollback.',
                        'priority' => 'Media',
                        'category' => 'Redes',
                        'owner' => 'Ana Torres',
                        'avatar' => '/images/user/user-02.jpg',
                        'dueDate' => '04 Dic',
                        'checklistDone' => 0,
                        'checklistTotal' => 3,
                        'comments' => 1,
                        'attachments' => 1,
                    ],
                ],
            ],
            [
                'id' => 'in-progress',
                'title' => 'En Progreso',
                'color' => '#465FFF',
                'items' => [
                    [
                        'id' => 't3',
                        'code' => 'TI-098',
                        'title' => 'Mantenimiento Servidor R750',
                        'description' => 'Reemplazo de disco NVMe degradado y reconstrucción de arreglo RAID-10.',
                        'priority' => 'Alta',
                        'category' => 'Infraestructura',
                        'owner' => 'Luis Gómez',
                        'avatar' => '/images/user/user-03.jpg',
                        'dueDate' => '02 Dic',
                        'checklistDone' => 3,
                        'checklistTotal' => 4,
                        'comments' => 5,
                        'attachments' => 3,
                    ],
                    [
                        'id' => 't6',
                        'code' => 'TI-106',
                        'title' => 'Configurar VLAN invitados',
                        'description' => 'Aislar tráfico Wi-Fi corporativo del segmento de visitas.',
                        'priority' => 'Media',
                        'category' => 'Redes',
                        'owner' => 'Ana Torres',
                        'avatar' => '/images/user/user-02.jpg',
                        'dueDate' => '06 Dic',
                        'checklistDone' => 1,
                        'checklistTotal' => 2,
                        'comments' => 2,
                        'attachments' => 0,
                    ],
                ],
            ],
            [
                'id' => 'review',
                'title' => 'En Revisión',
                'color' => '#F59E0B',
                'items' => [
                    [
                        'id' => 't4',
                        'code' => 'TI-095',
                        'title' => 'Auditoría de accesos VPN y 2FA',
                        'description' => 'Revocar credenciales inactivas del trimestre y validar tokens OTP.',
                        'priority' => 'Baja',
                        'category' => 'Seguridad',
                        'owner' => 'María Silva',
                        'avatar' => '/images/user/user-04.jpg',
                        'dueDate' => '05 Dic',
                        'checklistDone' => 4,
                        'checklistTotal' => 4,
                        'comments' => 4,
                        'attachments' => 2,
                    ],
                ],
            ],
            [
                'id' => 'done',
                'title' => 'Completado',
                'color' => '#10B981',
                'items' => [
                    [
                        'id' => 't5',
                        'code' => 'TI-090',
                        'title' => 'Backup automático diario validado',
                        'description' => 'Política de retención de 30 días y prueba de restauración exitosa.',
                        'priority' => 'Media',
                        'category' => 'Infraestructura',
                        'owner' => 'Sofía Castro',
                        'avatar' => '/images/user/user-06.jpg',
                        'dueDate' => '29 Nov',
                        'checklistDone' => 3,
                        'checklistTotal' => 3,
                        'comments' => 2,
                        'attachments' => 1,
                    ],
                ],
            ],
        ];
    }
}
