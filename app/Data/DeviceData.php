<?php

namespace App\Data;

class DeviceData
{
    /**
     * @return array<int, array<string, string>>
     */
    public static function all(): array
    {
        return [
            ['name' => 'ThinkPad X1 Carbon', 'code' => 'INV-LPT-01', 'status' => 'Disponible', 'zone' => 'Zona A', 'owner' => 'Carlos P.'],
            ['name' => 'Dell PowerEdge R750', 'code' => 'INV-SRV-01', 'status' => 'Asignado', 'zone' => 'Zona B', 'owner' => 'Luis G.'],
            ['name' => 'Cisco Catalyst 48P', 'code' => 'INV-NET-02', 'status' => 'Asignado', 'zone' => 'Zona B', 'owner' => 'Ana T.'],
            ['name' => 'Workstation CAD 3D', 'code' => 'INV-WS-04', 'status' => 'Mantenimiento', 'zone' => 'Zona C', 'owner' => 'María S.'],
            ['name' => 'Dell UltraSharp 27"', 'code' => 'INV-MON-08', 'status' => 'Disponible', 'zone' => 'Zona A', 'owner' => 'Soporte TI'],
            ['name' => 'APC Smart-UPS 3000', 'code' => 'INV-UPS-03', 'status' => 'Asignado', 'zone' => 'Zona B', 'owner' => 'Infraestructura'],
            ['name' => 'MacBook Pro 14"', 'code' => 'INV-LPT-09', 'status' => 'Asignado', 'zone' => 'Zona A', 'owner' => 'Jorge R.'],
            ['name' => 'Synology RackStation', 'code' => 'INV-NAS-02', 'status' => 'Disponible', 'zone' => 'Zona B', 'owner' => 'Backups'],
            ['name' => 'iPad Pro 12.9"', 'code' => 'INV-TAB-06', 'status' => 'Mantenimiento', 'zone' => 'Zona C', 'owner' => 'Diseño'],
            ['name' => 'HP LaserJet Pro', 'code' => 'INV-PRN-11', 'status' => 'Disponible', 'zone' => 'Zona A', 'owner' => 'Administración'],
            ['name' => 'Fortinet FortiGate 60F', 'code' => 'INV-FW-01', 'status' => 'Asignado', 'zone' => 'Zona B', 'owner' => 'Seguridad'],
            ['name' => 'Logitech Rally Bar', 'code' => 'INV-VID-05', 'status' => 'Disponible', 'zone' => 'Zona C', 'owner' => 'Salas'],
        ];
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    public static function mapAssets(): array
    {
        return [
            ['id' => 'zone-1', 'type' => 'zone', 'label' => 'Zona A · Servidores', 'x' => 20, 'y' => 20, 'width' => 360, 'height' => 220, 'fill' => '#465FFF'],
            ['id' => 'zone-2', 'type' => 'zone', 'label' => 'Zona B · Estaciones TI', 'x' => 420, 'y' => 20, 'width' => 360, 'height' => 220, 'fill' => '#10B981'],
            ['id' => 'zone-3', 'type' => 'zone', 'label' => 'Zona C · Almacén Repuestos', 'x' => 20, 'y' => 270, 'width' => 760, 'height' => 190, 'fill' => '#F59E0B'],
            ['id' => 'srv-1', 'type' => 'rect', 'label' => 'Rack Principal 01', 'code' => 'INV-RCK-001', 'category' => 'Rack', 'status' => 'Asignado', 'assignedTo' => 'DataCenter', 'x' => 40, 'y' => 60, 'width' => 140, 'height' => 56, 'fill' => '#1D2D44'],
            ['id' => 'srv-2', 'type' => 'rect', 'label' => 'Servidor Backup', 'code' => 'INV-SRV-014', 'category' => 'Servidor', 'status' => 'Mantenimiento', 'assignedTo' => 'Infraestructura', 'x' => 200, 'y' => 60, 'width' => 150, 'height' => 56, 'fill' => '#0EA5E9'],
            ['id' => 'pc-1', 'type' => 'rect', 'label' => 'Workstation Dev 01', 'code' => 'INV-PC-104', 'category' => 'Workstation', 'status' => 'Disponible', 'assignedTo' => 'Soporte TI', 'x' => 440, 'y' => 60, 'width' => 150, 'height' => 56, 'fill' => '#465FFF'],
            ['id' => 'pc-2', 'type' => 'rect', 'label' => 'Workstation QA 02', 'code' => 'INV-PC-108', 'category' => 'Workstation', 'status' => 'Asignado', 'assignedTo' => 'Equipo QA', 'x' => 610, 'y' => 60, 'width' => 150, 'height' => 56, 'fill' => '#6366F1'],
            ['id' => 'rep-1', 'type' => 'rect', 'label' => 'UPS 3000VA', 'code' => 'INV-UPS-009', 'category' => 'Energía', 'status' => 'Disponible', 'assignedTo' => 'Almacén TI', 'x' => 60, 'y' => 320, 'width' => 150, 'height' => 56, 'fill' => '#059669'],
            ['id' => 'mon-1', 'type' => 'rect', 'label' => 'Monitor UltraSharp', 'code' => 'INV-MON-008', 'category' => 'Monitor', 'status' => 'Disponible', 'assignedTo' => 'Almacén TI', 'x' => 230, 'y' => 320, 'width' => 150, 'height' => 56, 'fill' => '#0BA5EC'],
            ['id' => 'prn-1', 'type' => 'rect', 'label' => 'LaserJet Pro', 'code' => 'INV-PRN-011', 'category' => 'Impresora', 'status' => 'Disponible', 'assignedTo' => 'Administración', 'x' => 400, 'y' => 320, 'width' => 150, 'height' => 56, 'fill' => '#12B76A'],
            ['id' => 'lap-1', 'type' => 'rect', 'label' => 'MacBook Pro 14', 'code' => 'INV-LPT-009', 'category' => 'Laptop', 'status' => 'Asignado', 'assignedTo' => 'Jorge Ruiz', 'x' => 610, 'y' => 150, 'width' => 150, 'height' => 56, 'fill' => '#6366F1'],
        ];
    }
}
