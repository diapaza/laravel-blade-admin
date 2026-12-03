<?php

namespace App\Data;

class ConfigurationData
{
    /**
     * @return array<string, mixed>
     */
    public static function defaults(): array
    {
        return [
            // General
            'workspaceName' => 'TailAdmin Blade Enterprise',
            'domain' => 'admin.tailadmin.local',
            'supportEmail' => 'soporte@tailadmin.local',
            'fiscalCloseDate' => '2026-12-31',
            'description' => 'Panel administrativo central de operaciones, inventario TI y analítica.',
            'timezone' => 'America/Lima',
            'language' => 'es',
            'currency' => 'USD',
            'brandColor' => '#465FFF',

            // Appearance
            'density' => 'normal',
            'sidebarExpandedByDefault' => true,
            'showSidebarBadges' => true,
            'reducedMotion' => false,

            // Notifications
            'emailOrders' => true,
            'emailInventory' => true,
            'emailSecurity' => true,
            'pushAlerts' => true,
            'weeklyDigest' => true,
            'digestFrequency' => 'weekly',
            'quietHoursStart' => '22:00',
            'quietHoursEnd' => '07:00',

            // Security
            'twoFactorEnabled' => false,
            'requireStrongPasswords' => true,
            'sessionTimeout' => 60,
            'allowedIps' => ['192.168.10.0/24'],

            // Integrations
            'apiKey' => 'ta_live_9f8a7b6c5d4e3f2a1b0c',
            'webhookUrl' => 'https://api.tailadmin.local/webhooks/events',
            'webhookEvents' => ['order.created', 'inventory.low'],
            'sandboxMode' => false,
        ];
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    public static function sessions(): array
    {
        return [
            ['id' => 's1', 'device' => 'macOS · Chrome', 'location' => 'Lima, PE', 'ip' => '190.42.11.8', 'lastActive' => 'Ahora', 'current' => true],
            ['id' => 's2', 'device' => 'Windows · Edge', 'location' => 'Madrid, ES', 'ip' => '88.21.44.12', 'lastActive' => 'Hace 2 h', 'current' => false],
            ['id' => 's3', 'device' => 'iPhone 15 · Safari', 'location' => 'Ciudad de México, MX', 'ip' => '187.10.5.33', 'lastActive' => 'Ayer', 'current' => false],
        ];
    }
}
