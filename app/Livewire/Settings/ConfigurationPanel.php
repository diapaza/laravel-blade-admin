<?php

namespace App\Livewire\Settings;

use Livewire\Component;

class ConfigurationPanel extends Component
{
    public string $activeTab = 'general';

    public string $workspaceName = 'TailAdmin Blade Enterprise';

    public string $domain = 'admin.tailadmin.local';

    public string $supportEmail = 'soporte@tailadmin.local';

    public string $timezone = 'America/Lima';

    public string $language = 'es';

    public string $currency = 'USD';

    public string $brandColor = '#465FFF';

    public string $density = 'normal';

    public bool $emailOrders = true;

    public bool $emailInventory = true;

    public bool $emailSecurity = true;

    public bool $pushAlerts = true;

    public bool $twoFactorEnabled = false;

    public bool $requireStrongPasswords = true;

    public int $sessionTimeout = 60;

    public string $apiKey = 'ta_live_9f8a7b6c5d4e3f2a1b0c';

    public string $webhookUrl = 'https://api.tailadmin.local/webhooks/events';

    public bool $sandboxMode = false;

    public function save(): void
    {
        $this->dispatch('toast', type: 'success', message: 'Configuración guardada correctamente.');
    }

    public function regenerateApiKey(): void
    {
        $this->apiKey = 'ta_live_' . bin2hex(random_bytes(10));
        $this->dispatch('toast', type: 'info', message: 'Nueva API Key generada.');
    }

    public function resetDefaults(): void
    {
        $this->workspaceName = 'TailAdmin Blade Enterprise';
        $this->density = 'normal';
        $this->twoFactorEnabled = false;
        $this->sessionTimeout = 60;
        $this->dispatch('toast', type: 'warning', message: 'Valores predeterminados restaurados.');
    }

    public function getSecurityScoreProperty(): int
    {
        $score = 45;
        if ($this->twoFactorEnabled) {
            $score += 35;
        }
        if ($this->requireStrongPasswords) {
            $score += 20;
        }

        return $score;
    }

    public function render()
    {
        return view('livewire.settings.configuration-panel');
    }
}
