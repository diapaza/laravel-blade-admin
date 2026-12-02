@props([
    'apiKey' => '',
    'webhookUrl' => '',
    'webhookEvents' => [],
    'sandboxMode' => false,
])

<div class="space-y-6">
    <x-base.card title="Acceso API y Webhooks">
        <div class="space-y-5">
            <div>
                <x-base.label>API Key de producción</x-base.label>
                <div class="flex flex-wrap items-center gap-2">
                    <div class="min-w-0 flex-1">
                        <x-base.input :value="$apiKey" readonly class="font-mono text-xs" />
                    </div>
                    <x-base.copy-button :text="$apiKey" label="Copiar" copied-label="Copiado" />
                    <x-base.button size="sm" variant="outline" wire:click="regenerateApiKey">
                        <x-lucide-rotate-ccw class="h-3.5 w-3.5" /> Rotar
                    </x-base.button>
                </div>
            </div>

            <div>
                <x-base.label for="cfg-webhook">URL de Webhook</x-base.label>
                <x-base.input id="cfg-webhook" wire:model="webhookUrl" type="url" placeholder="https://api.empresa.com/webhooks" />
            </div>

            <div>
                <x-base.label>Eventos suscritos</x-base.label>
                <x-base.multi-select :selected="$webhookEvents" :options="[
                    ['value' => 'order.created', 'label' => 'order.created'],
                    ['value' => 'order.updated', 'label' => 'order.updated'],
                    ['value' => 'inventory.low', 'label' => 'inventory.low'],
                    ['value' => 'user.login', 'label' => 'user.login'],
                ]" placeholder="Seleccionar eventos..." />
            </div>

            <x-shared.settings-row title="Modo Sandbox" description="Envía eventos a pruebas sin afectar producción." icon="flask-conical" icon-tone="warning">
                <x-base.switch wire:model.live="sandboxMode" :checked="$sandboxMode" color="warning" size="sm" />
            </x-shared.settings-row>
        </div>
    </x-base.card>

    <x-base.card title="Respaldo y Zona de Peligro">
        <x-base.alert variant="warning" title="Restablecer configuración" message="Devolverá todas las pestañas a sus valores de fábrica." />

        <div class="mt-4 flex flex-wrap items-center justify-end gap-3">
            <x-base.button size="sm" variant="outline" wire:click="exportJson">
                <x-lucide-download class="h-3.5 w-3.5" /> Exportar JSON
            </x-base.button>
            <x-base.button size="sm" variant="danger" wire:click="resetDefaults">
                <x-lucide-rotate-ccw class="h-3.5 w-3.5" /> Restablecer
            </x-base.button>
        </div>
    </x-base.card>
</div>
