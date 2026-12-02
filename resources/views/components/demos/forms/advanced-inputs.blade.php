<div class="space-y-5">
    <x-base.slider label="Umbral de alerta CPU" :value="75" :min="10" :max="100" :step="5" unit="%" />

    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
        <div>
            <x-base.label>Cantidad en stock</x-base.label>
            <x-base.number-input :value="24" :min="0" :max="500" suffix="u." />
        </div>
        <div>
            <x-base.label>Precio unitario</x-base.label>
            <x-base.number-input :value="450" :min="0" :step="10" prefix="$" />
        </div>
    </div>

    <div>
        <x-base.label>Etiquetas del activo (Enter o coma)</x-base.label>
        <x-base.tag-input :tags="['TI', 'Almacén A', 'Garantía']" placeholder="Agregar etiqueta..." />
    </div>

    <div>
        <x-base.label>Fecha de auditoría</x-base.label>
        <x-base.date-picker :value="now()->format('Y-m-d')" />
    </div>

    <div>
        <x-base.label>Color de etiqueta / zona</x-base.label>
        <x-base.color-picker value="#465FFF" />
    </div>
</div>
