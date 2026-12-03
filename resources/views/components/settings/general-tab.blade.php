<div class="space-y-6">
    <x-shared.component-card title="Identidad de la Organización" desc="Información principal del espacio de trabajo y correo de contacto.">
        <div class="grid grid-cols-1 gap-5 md:grid-cols-2">
            <div>
                <x-base.label for="cfg-workspace">Nombre del espacio de trabajo</x-base.label>
                <x-base.input id="cfg-workspace" x-model="values.workspaceName" @input="markDirty()" placeholder="Ej. TailAdmin Enterprise" />
            </div>
            <div>
                <x-base.label for="cfg-domain">Dominio principal</x-base.label>
                <x-base.input id="cfg-domain" x-model="values.domain" @input="markDirty()" placeholder="admin.empresa.com" />
            </div>
            <div>
                <x-base.label for="cfg-email">Correo de soporte</x-base.label>
                <x-base.input id="cfg-email" x-model="values.supportEmail" @input="markDirty()" type="email" placeholder="soporte@empresa.com" />
            </div>
            <div>
                <x-base.label>Fecha de cierre fiscal</x-base.label>
                <x-base.date-picker x-model="values.fiscalCloseDate" @change="markDirty()" />
            </div>
            <div class="md:col-span-2">
                <x-base.label for="cfg-desc">Descripción del entorno</x-base.label>
                <x-base.textarea id="cfg-desc" x-model="values.description" @input="markDirty()" rows="3" placeholder="Describe el propósito de este panel..." />
            </div>
        </div>
    </x-shared.component-card>

    <x-shared.component-card title="Región, Moneda y Marca" desc="Configuración regional y color de acento corporativo.">
        <div class="grid grid-cols-1 gap-5 md:grid-cols-3">
            <div>
                <x-base.label>Zona horaria</x-base.label>
                <x-base.select x-model="values.timezone" @change="markDirty()" :options="[
                    ['value' => 'America/Lima', 'label' => '(UTC-05:00) Lima / Bogotá'],
                    ['value' => 'America/Mexico_City', 'label' => '(UTC-06:00) Ciudad de México'],
                    ['value' => 'America/New_York', 'label' => '(UTC-05:00) Nueva York'],
                    ['value' => 'Europe/Madrid', 'label' => '(UTC+01:00) Madrid'],
                ]" />
            </div>
            <div>
                <x-base.label>Idioma de la interfaz</x-base.label>
                <x-base.select x-model="values.language" @change="markDirty()" :options="[
                    ['value' => 'es', 'label' => 'Español (ES)'],
                    ['value' => 'en', 'label' => 'English (US)'],
                    ['value' => 'pt', 'label' => 'Português (BR)'],
                ]" />
            </div>
            <div>
                <x-base.label>Moneda por defecto</x-base.label>
                <x-base.select x-model="values.currency" @change="markDirty()" :options="[
                    ['value' => 'USD', 'label' => 'USD ($) - Dólar estadounidense'],
                    ['value' => 'PEN', 'label' => 'PEN (S/) - Sol peruano'],
                    ['value' => 'EUR', 'label' => 'EUR (€) - Euro'],
                    ['value' => 'MXN', 'label' => 'MXN ($) - Peso mexicano'],
                ]" />
            </div>
        </div>

        <div class="mt-5 border-t border-gray-100 pt-5 dark:border-gray-800">
            <x-base.label>Color corporativo principal</x-base.label>
            <x-base.color-picker x-model="values.brandColor" @input="markDirty()" class="mt-2" />
        </div>
    </x-shared.component-card>
</div>
