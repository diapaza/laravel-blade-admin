<div class="space-y-6">
    <!-- Top Bar -->
    <div class="flex flex-wrap items-center justify-between gap-4 rounded-2xl border border-gray-200 bg-white px-5 py-4 shadow-theme-sm dark:border-gray-800 dark:bg-white/[0.03]">
        <div class="flex items-center gap-3.5">
            <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-brand-50 text-brand-600 dark:bg-brand-500/15 dark:text-brand-400">
                <x-lucide-settings class="h-5 w-5" />
            </div>
            <div>
                <h2 class="text-base font-semibold text-gray-800 dark:text-white/90">Configuración del Sistema</h2>
                <p class="text-xs text-gray-500 dark:text-gray-400">Organización, apariencia, alertas, seguridad e integraciones API.</p>
            </div>
        </div>
        <div class="flex items-center gap-2">
            <x-base.button size="sm" variant="outline" wire:click="resetDefaults">Restablecer</x-base.button>
            <x-base.button size="sm" wire:click="save">Guardar cambios</x-base.button>
        </div>
    </div>

    <div class="flex flex-col gap-6 lg:flex-row">
        <!-- Vertical Tabs -->
        <div class="flex shrink-0 flex-row gap-1.5 overflow-x-auto lg:w-60 lg:flex-col">
            @foreach ([
                ['id' => 'general', 'label' => 'General', 'icon' => 'building-2'],
                ['id' => 'appearance', 'label' => 'Apariencia', 'icon' => 'palette'],
                ['id' => 'notifications', 'label' => 'Notificaciones', 'icon' => 'bell'],
                ['id' => 'security', 'label' => 'Seguridad', 'icon' => 'shield-check'],
                ['id' => 'integrations', 'label' => 'Integraciones y API', 'icon' => 'webhook'],
            ] as $tab)
                <button
                    type="button"
                    wire:click="$set('activeTab', '{{ $tab['id'] }}')"
                    class="inline-flex items-center gap-2.5 whitespace-nowrap rounded-xl px-4 py-2.5 text-sm font-medium transition-colors {{ $activeTab === $tab['id'] ? 'bg-brand-50 text-brand-600 dark:bg-brand-500/15 dark:text-brand-400' : 'text-gray-600 hover:bg-gray-100 dark:text-gray-400 dark:hover:bg-white/5' }}"
                >
                    <x-dynamic-component :component="'lucide-' . $tab['icon']" class="h-4 w-4 shrink-0" />
                    <span>{{ $tab['label'] }}</span>
                </button>
            @endforeach
        </div>

        <!-- Tab Content -->
        <div class="min-w-0 flex-1 space-y-6">
            @if ($activeTab === 'general')
                <x-shared.component-card title="Identidad de la Organización">
                    <div class="grid grid-cols-1 gap-5 md:grid-cols-2">
                        <div>
                            <x-base.label label="Espacio de trabajo" />
                            <x-base.input wire:model="workspaceName" />
                        </div>
                        <div>
                            <x-base.label label="Dominio principal" />
                            <x-base.input wire:model="domain" />
                        </div>
                        <div>
                            <x-base.label label="Correo de soporte" />
                            <x-base.input wire:model="supportEmail" type="email" />
                        </div>
                        <div>
                            <x-base.label label="Zona horaria" />
                            <x-base.select wire:model="timezone" :options="[
                                ['value' => 'America/Lima', 'label' => '(UTC-05:00) Lima / Bogotá'],
                                ['value' => 'America/Mexico_City', 'label' => '(UTC-06:00) Ciudad de México'],
                                ['value' => 'Europe/Madrid', 'label' => '(UTC+01:00) Madrid'],
                            ]" />
                        </div>
                    </div>
                    <div class="border-t border-gray-100 pt-4 dark:border-gray-800">
                        <x-base.label label="Color corporativo" />
                        <x-base.color-picker :value="$brandColor" />
                    </div>
                </x-shared.component-card>
            @elseif ($activeTab === 'appearance')
                <x-shared.component-card title="Tema de la Interfaz">
                    <div x-data class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                        <button
                            type="button"
                            @click="$store.theme.set('light')"
                            :class="!$store.theme.isDark ? 'border-brand-500 bg-brand-50/40 dark:bg-brand-500/10' : 'border-gray-200 dark:border-gray-800'"
                            class="flex flex-col gap-3 rounded-xl border-2 p-4 text-left transition-all"
                        >
                            <div class="flex h-16 w-full overflow-hidden rounded-lg border border-gray-200 bg-gray-50">
                                <div class="w-1/4 bg-[#1D2D44]"></div>
                                <div class="flex-1 p-2"><div class="h-full rounded bg-white border border-gray-200"></div></div>
                            </div>
                            <span class="inline-flex items-center gap-2 text-sm font-semibold text-gray-800 dark:text-white/90">
                                <x-lucide-sun class="h-4 w-4 text-amber-500" /> Modo Claro
                            </span>
                        </button>
                        <button
                            type="button"
                            @click="$store.theme.set('dark')"
                            :class="$store.theme.isDark ? 'border-brand-500 bg-brand-50/40 dark:bg-brand-500/10' : 'border-gray-200 dark:border-gray-800'"
                            class="flex flex-col gap-3 rounded-xl border-2 p-4 text-left transition-all"
                        >
                            <div class="flex h-16 w-full overflow-hidden rounded-lg border border-gray-800 bg-gray-900">
                                <div class="w-1/4 bg-[#0D1321]"></div>
                                <div class="flex-1 p-2"><div class="h-full rounded bg-gray-800 border border-gray-700"></div></div>
                            </div>
                            <span class="inline-flex items-center gap-2 text-sm font-semibold text-gray-800 dark:text-white/90">
                                <x-lucide-moon class="h-4 w-4 text-indigo-400" /> Modo Oscuro
                            </span>
                        </button>
                    </div>
                </x-shared.component-card>
            @elseif ($activeTab === 'notifications')
                <x-shared.component-card title="Canales de Notificación">
                    <x-shared.settings-row title="Pedidos y movimientos" description="Avisos al registrar nuevas órdenes." icon="shopping-bag" icon-tone="brand">
                        <x-base.switch wire:model="emailOrders" :checked="$emailOrders" size="sm" />
                    </x-shared.settings-row>
                    <x-shared.settings-row title="Alertas de inventario TI" description="Cambios a mantenimiento o stock crítico." icon="package" icon-tone="warning">
                        <x-base.switch wire:model="emailInventory" :checked="$emailInventory" color="warning" size="sm" />
                    </x-shared.settings-row>
                    <x-shared.settings-row title="Seguridad y accesos" description="Inicios de sesión desde dispositivos nuevos." icon="shield-alert" icon-tone="error">
                        <x-base.switch wire:model="emailSecurity" :checked="$emailSecurity" color="error" size="sm" />
                    </x-shared.settings-row>
                    <x-shared.settings-row title="Notificaciones Push" description="Alertas instantáneas en el navegador." icon="bell-ring" icon-tone="success">
                        <x-base.switch wire:model="pushAlerts" :checked="$pushAlerts" color="success" size="sm" />
                    </x-shared.settings-row>
                </x-shared.component-card>
            @elseif ($activeTab === 'security')
                <div class="flex flex-col gap-3 rounded-2xl border border-gray-200 bg-white p-5 shadow-theme-sm sm:flex-row sm:items-center sm:justify-between dark:border-gray-800 dark:bg-white/[0.03]">
                    <div class="flex items-center gap-3">
                        <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-success-50 text-success-600 dark:bg-success-500/15">
                            <x-lucide-shield-check class="h-5 w-5" />
                        </div>
                        <div>
                            <p class="text-sm font-semibold text-gray-800 dark:text-white/90">Nivel de protección: {{ $this->securityScore }}%</p>
                            <p class="text-xs text-gray-500 dark:text-gray-400">Activa 2FA para alcanzar 100%.</p>
                        </div>
                    </div>
                    <div class="w-full sm:w-44">
                        <x-base.progress-bar :value="$this->securityScore" :color="$this->securityScore >= 80 ? 'success' : 'warning'" size="sm" />
                    </div>
                </div>

                <x-shared.component-card title="Autenticación y Sesión">
                    <x-shared.settings-row title="Autenticación en dos pasos (2FA)" description="Solicita código OTP de 6 dígitos." icon="smartphone" icon-tone="success">
                        <x-base.switch wire:model.live="twoFactorEnabled" :checked="$twoFactorEnabled" color="success" size="sm" />
                    </x-shared.settings-row>
                    @if ($twoFactorEnabled)
                        <div class="rounded-xl border border-brand-200 bg-brand-50/40 p-4 dark:border-brand-500/30 dark:bg-brand-500/10">
                            <p class="mb-2 text-xs font-medium text-gray-700 dark:text-gray-300">Código OTP de confirmación:</p>
                            <x-base.otp-input :length="6" />
                        </div>
                    @endif
                    <x-shared.settings-row title="Contraseñas robustas" description="Exige mayúsculas, números y símbolos." icon="lock" icon-tone="brand">
                        <x-base.switch wire:model.live="requireStrongPasswords" :checked="$requireStrongPasswords" size="sm" />
                    </x-shared.settings-row>
                    <div class="pt-3">
                        <x-base.slider wire:model="sessionTimeout" label="Expiración por inactividad" :value="$sessionTimeout" :min="15" :max="240" :step="15" unit=" min" />
                    </div>
                </x-shared.component-card>
            @else
                <x-shared.component-card title="API Key y Webhooks">
                    <div>
                        <x-base.label label="API Key de producción" />
                        <div class="flex flex-wrap items-center gap-2">
                            <div class="min-w-0 flex-1">
                                <x-base.input :value="$apiKey" readonly class="font-mono text-xs" />
                            </div>
                            <x-base.copy-button :text="$apiKey" />
                            <x-base.button size="sm" variant="outline" wire:click="regenerateApiKey">
                                <x-lucide-rotate-ccw class="h-3.5 w-3.5" /> Rotar
                            </x-base.button>
                        </div>
                    </div>
                    <div>
                        <x-base.label label="URL de Webhook" />
                        <x-base.input wire:model="webhookUrl" type="url" />
                    </div>
                    <x-shared.settings-row title="Modo Sandbox" description="Envía eventos a pruebas sin afectar producción." icon="flask-conical" icon-tone="warning">
                        <x-base.switch wire:model="sandboxMode" :checked="$sandboxMode" color="warning" size="sm" />
                    </x-shared.settings-row>
                </x-shared.component-card>
            @endif
        </div>
    </div>
</div>
