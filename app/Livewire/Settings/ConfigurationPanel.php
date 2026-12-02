<?php

namespace App\Livewire\Settings;

use Livewire\Component;

class ConfigurationPanel extends Component
{
    public string $activeTab = 'general';

    public bool $isDirty = false;

    // General
    public string $workspaceName = 'TailAdmin Blade Enterprise';

    public string $domain = 'admin.tailadmin.local';

    public string $supportEmail = 'soporte@tailadmin.local';

    public string $fiscalCloseDate = '2026-12-31';

    public string $description = 'Panel administrativo central de operaciones, inventario TI y analítica.';

    public string $timezone = 'America/Lima';

    public string $language = 'es';

    public string $currency = 'USD';

    public string $brandColor = '#465FFF';

    // Appearance
    public string $density = 'normal';

    public bool $sidebarExpandedByDefault = true;

    public bool $showSidebarBadges = true;

    public bool $reducedMotion = false;

    // Notifications
    public bool $emailOrders = true;

    public bool $emailInventory = true;

    public bool $emailSecurity = true;

    public bool $pushAlerts = true;

    public bool $weeklyDigest = true;

    public string $digestFrequency = 'weekly';

    public string $quietHoursStart = '22:00';

    public string $quietHoursEnd = '07:00';

    // Security
    public bool $twoFactorEnabled = false;

    public bool $requireStrongPasswords = true;

    public int $sessionTimeout = 60;

    /** @var array<int, string> */
    public array $allowedIps = ['192.168.10.0/24'];

    public string $currentPassword = '';

    public string $newPassword = '';

    public string $otpCode = '';

    /** @var array<int, array<string, mixed>> */
    public array $sessions = [];

    // Integrations
    public string $apiKey = 'ta_live_9f8a7b6c5d4e3f2a1b0c';

    public string $webhookUrl = 'https://api.tailadmin.local/webhooks/events';

    /** @var array<int, string> */
    public array $webhookEvents = ['order.created', 'inventory.low'];

    public bool $sandboxMode = false;

    public function mount(): void
    {
        $this->sessions = [
            ['id' => 's1', 'device' => 'macOS · Chrome', 'location' => 'Lima, PE', 'ip' => '190.42.11.8', 'lastActive' => 'Ahora', 'current' => true],
            ['id' => 's2', 'device' => 'Windows · Edge', 'location' => 'Madrid, ES', 'ip' => '88.21.44.12', 'lastActive' => 'Hace 2 h', 'current' => false],
            ['id' => 's3', 'device' => 'iPhone 15 · Safari', 'location' => 'Ciudad de México, MX', 'ip' => '187.10.5.33', 'lastActive' => 'Ayer', 'current' => false],
        ];
    }

    public function updated(string $property): void
    {
        if (in_array($property, ['activeTab', 'currentPassword', 'newPassword', 'otpCode'], true)) {
            return;
        }

        $this->isDirty = true;
    }

    public function save(): void
    {
        $this->isDirty = false;
        $this->dispatch('toast', type: 'success', message: 'Configuración guardada correctamente.');
    }

    public function exportJson(): void
    {
        $payload = [
            'general' => [
                'workspaceName' => $this->workspaceName,
                'domain' => $this->domain,
                'supportEmail' => $this->supportEmail,
                'fiscalCloseDate' => $this->fiscalCloseDate,
                'description' => $this->description,
                'timezone' => $this->timezone,
                'language' => $this->language,
                'currency' => $this->currency,
                'brandColor' => $this->brandColor,
            ],
            'appearance' => [
                'density' => $this->density,
                'sidebarExpandedByDefault' => $this->sidebarExpandedByDefault,
                'showSidebarBadges' => $this->showSidebarBadges,
                'reducedMotion' => $this->reducedMotion,
            ],
            'notifications' => [
                'emailOrders' => $this->emailOrders,
                'emailInventory' => $this->emailInventory,
                'emailSecurity' => $this->emailSecurity,
                'pushAlerts' => $this->pushAlerts,
                'weeklyDigest' => $this->weeklyDigest,
                'digestFrequency' => $this->digestFrequency,
                'quietHoursStart' => $this->quietHoursStart,
                'quietHoursEnd' => $this->quietHoursEnd,
            ],
            'security' => [
                'twoFactorEnabled' => $this->twoFactorEnabled,
                'requireStrongPasswords' => $this->requireStrongPasswords,
                'sessionTimeout' => $this->sessionTimeout,
                'allowedIps' => $this->allowedIps,
            ],
            'integrations' => [
                'apiKey' => $this->apiKey,
                'webhookUrl' => $this->webhookUrl,
                'webhookEvents' => $this->webhookEvents,
                'sandboxMode' => $this->sandboxMode,
            ],
        ];

        $this->dispatch('export-config', data: $payload);
        $this->dispatch('toast', type: 'info', message: 'Archivo tailadmin-configuration.json descargado.');
    }

    public function regenerateApiKey(): void
    {
        $this->apiKey = 'ta_live_' . bin2hex(random_bytes(10));
        $this->isDirty = true;
        $this->dispatch('toast', type: 'success', message: 'Nueva API Key generada. Recuerda guardar los cambios.');
    }

    public function updatePassword(): void
    {
        $this->validate([
            'currentPassword' => 'required',
            'newPassword' => 'required|min:8',
        ]);

        $this->currentPassword = '';
        $this->newPassword = '';
        $this->dispatch('toast', type: 'success', message: 'Contraseña actualizada correctamente.');
    }

    public function revokeSession(string $id): void
    {
        $this->sessions = array_values(array_filter(
            $this->sessions,
            fn (array $session) => $session['id'] !== $id
        ));

        $this->dispatch('toast', type: 'info', message: 'Sesión remota cerrada correctamente.');
    }

    public function resetDefaults(): void
    {
        $this->resetExcept(['activeTab', 'sessions', 'currentPassword', 'newPassword', 'otpCode']);
        $this->mount();
        $this->isDirty = false;
        $this->dispatch('toast', type: 'warning', message: 'Configuración restablecida a los valores predeterminados.');
    }

    public function getSecurityScoreProperty(): int
    {
        $score = 25;

        if ($this->twoFactorEnabled) {
            $score += 35;
        }

        if ($this->requireStrongPasswords) {
            $score += 20;
        }

        if (count($this->allowedIps) > 0) {
            $score += 20;
        }

        return $score;
    }

    public function render()
    {
        return view('livewire.settings.configuration-panel');
    }
}
