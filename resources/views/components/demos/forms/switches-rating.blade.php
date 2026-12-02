<div class="space-y-5">
    <div class="flex flex-col items-start gap-3.5">
        <x-base.switch label="Notificaciones push" description="Recibir alertas de inventario en tiempo real" :checked="true" />
        <x-base.switch label="Respaldo automático" description="Sincronizar cambios diariamente a medianoche" color="success" :checked="true" />
    </div>

    <div class="border-t border-gray-100 pt-4 dark:border-gray-800">
        <x-base.label>Soft Pill Switch</x-base.label>
        <div class="mt-3 flex flex-col items-start gap-4">
            <x-base.switch variant="soft" rounded="lg" size="sm" label="Desactivado" />
            <x-base.switch variant="soft" rounded="full" size="sm" label="Activado" :checked="true" />
        </div>
    </div>

    <div class="border-t border-gray-100 pt-4 dark:border-gray-800">
        <x-base.label>Calificación de satisfacción</x-base.label>
        <div class="mt-2 flex flex-wrap items-center gap-6">
            <x-base.rating :value="4" />
            <x-base.rating :value="4" readonly />
        </div>
    </div>
</div>
