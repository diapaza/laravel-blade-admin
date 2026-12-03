<div class="space-y-6">
    <x-base.card title="Canales de Notificación">
        <x-shared.settings-row title="Pedidos y movimientos" description="Avisos al registrar nuevas órdenes." icon="shopping-bag" icon-tone="brand">
            <x-base.switch x-model="values.emailOrders" @change="markDirty()" size="sm" />
        </x-shared.settings-row>
        <x-shared.settings-row title="Alertas de inventario TI" description="Cambios a mantenimiento o stock crítico." icon="package" icon-tone="warning">
            <x-base.switch x-model="values.emailInventory" @change="markDirty()" color="warning" size="sm" />
        </x-shared.settings-row>
        <x-shared.settings-row title="Seguridad y accesos" description="Inicios de sesión desde dispositivos nuevos." icon="shield-alert" icon-tone="error">
            <x-base.switch x-model="values.emailSecurity" @change="markDirty()" color="error" size="sm" />
        </x-shared.settings-row>
        <x-shared.settings-row title="Notificaciones Push" description="Alertas instantáneas en el navegador." icon="bell-ring" icon-tone="success">
            <x-base.switch x-model="values.pushAlerts" @change="markDirty()" color="success" size="sm" />
        </x-shared.settings-row>
        <x-shared.settings-row title="Resumen periódico" description="Consolidado automático por correo." icon="mail" icon-tone="neutral">
            <x-base.switch x-model="values.weeklyDigest" @change="markDirty()" size="sm" />
        </x-shared.settings-row>
    </x-base.card>

    <x-base.card title="Horario Silencioso">
        <div class="grid grid-cols-1 gap-5 md:grid-cols-3">
            <div>
                <x-base.label>Frecuencia de resumen</x-base.label>
                <x-base.select x-model="values.digestFrequency" @change="markDirty()" :options="[
                    ['value' => 'daily', 'label' => 'Diario (08:00 AM)'],
                    ['value' => 'weekly', 'label' => 'Semanal (Lunes)'],
                    ['value' => 'monthly', 'label' => 'Mensual (Día 1)'],
                ]" />
            </div>
            <div>
                <x-base.label for="cfg-quiet-start">Desde</x-base.label>
                <x-base.input id="cfg-quiet-start" x-model="values.quietHoursStart" @input="markDirty()" type="time" />
            </div>
            <div>
                <x-base.label for="cfg-quiet-end">Hasta</x-base.label>
                <x-base.input id="cfg-quiet-end" x-model="values.quietHoursEnd" @input="markDirty()" type="time" />
            </div>
        </div>
    </x-base.card>
</div>
