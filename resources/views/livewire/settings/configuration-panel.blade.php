<div class="space-y-6">
    <!-- Top Action Bar -->
    <div class="flex flex-wrap items-center justify-between gap-4 rounded-2xl border border-gray-200 bg-white px-5 py-4 shadow-theme-sm dark:border-gray-800 dark:bg-white/[0.03]">
        <div class="flex items-center gap-3.5">
            <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-brand-50 text-brand-600 dark:bg-brand-500/15 dark:text-brand-400">
                <x-lucide-settings class="h-5 w-5" />
            </div>
            <div>
                <div class="flex items-center gap-2.5">
                    <h2 class="text-base font-semibold text-gray-800 dark:text-white/90">Configuración del Sistema</h2>
                    @if ($isDirty)
                        <x-base.badge color="warning" variant="light" size="sm">Sin guardar</x-base.badge>
                    @else
                        <x-base.badge color="success" variant="light" size="sm">Sincronizado</x-base.badge>
                    @endif
                </div>
                <p class="mt-0.5 text-xs text-gray-500 dark:text-gray-400">
                    Organización, apariencia, alertas, seguridad e integraciones API.
                </p>
            </div>
        </div>

        <div x-data="{ open: false }" class="relative inline-flex" @click.outside="open = false">
            <button
                type="button"
                wire:click="save"
                class="inline-flex items-center gap-2 rounded-l-lg bg-brand-500 px-4 py-2.5 text-sm font-medium text-white transition-colors hover:bg-brand-600"
            >
                Guardar cambios
            </button>
            <button
                type="button"
                @click="open = !open"
                class="inline-flex items-center rounded-r-lg border-l border-white/20 bg-brand-500 px-2.5 py-2.5 text-white transition-colors hover:bg-brand-600"
                aria-label="More options"
            >
                <x-lucide-chevron-down class="h-4 w-4 transition-transform" ::class="open ? 'rotate-180' : ''" />
            </button>

            <div x-show="open" x-cloak x-transition class="absolute right-0 top-full z-40 mt-1.5 w-48 rounded-xl border border-gray-200 bg-white p-1.5 shadow-theme-lg dark:border-gray-800 dark:bg-gray-900">
                <button type="button" wire:click="exportJson" @click="open = false" class="flex w-full items-center gap-2 rounded-lg px-3 py-2 text-left text-xs font-medium text-gray-700 hover:bg-gray-100 dark:text-gray-300 dark:hover:bg-white/5">
                    <x-lucide-download class="h-3.5 w-3.5" /> Exportar JSON
                </button>
                <button type="button" wire:click="resetDefaults" @click="open = false" class="flex w-full items-center gap-2 rounded-lg px-3 py-2 text-left text-xs font-medium text-error-600 hover:bg-error-50 dark:text-error-400 dark:hover:bg-error-500/10">
                    <x-lucide-rotate-ccw class="h-3.5 w-3.5" /> Restablecer valores
                </button>
            </div>
        </div>
    </div>

    <div class="flex flex-col gap-6 lg:flex-row">
        <!-- Vertical tabs -->
        <div class="shrink-0 rounded-2xl border border-gray-200 bg-white p-2 dark:border-gray-800 dark:bg-white/[0.03] lg:w-60">
            <div class="flex flex-row gap-1 overflow-x-auto lg:flex-col">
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
                        @if ($tab['id'] === 'security' && count($sessions))
                            <span class="ml-auto inline-flex h-5 min-w-5 items-center justify-center rounded-full bg-brand-500/10 px-1.5 text-[11px] font-semibold text-brand-600 dark:bg-brand-500/20 dark:text-brand-400">{{ count($sessions) }}</span>
                        @endif
                    </button>
                @endforeach
            </div>
        </div>

        <!-- Tab content -->
        <div class="min-w-0 flex-1 space-y-6">
            @if ($activeTab === 'general')
                <x-shared.component-card title="Identidad de la Organización" desc="Información principal del espacio de trabajo y correo de contacto.">
                    <div class="grid grid-cols-1 gap-5 md:grid-cols-2">
                        <div>
                            <x-base.label for="cfg-workspace">Nombre del espacio de trabajo</x-base.label>
                            <x-base.input id="cfg-workspace" wire:model="workspaceName" placeholder="Ej. TailAdmin Enterprise" />
                        </div>
                        <div>
                            <x-base.label for="cfg-domain">Dominio principal</x-base.label>
                            <x-base.input id="cfg-domain" wire:model="domain" placeholder="admin.empresa.com" />
                        </div>
                        <div>
                            <x-base.label for="cfg-email">Correo de soporte</x-base.label>
                            <x-base.input id="cfg-email" wire:model="supportEmail" type="email" placeholder="soporte@empresa.com" />
                        </div>
                        <div>
                            <x-base.label>Fecha de cierre fiscal</x-base.label>
                            <x-base.date-picker wire:model="fiscalCloseDate" :value="$fiscalCloseDate" />
                        </div>
                        <div class="md:col-span-2">
                            <x-base.label for="cfg-desc">Descripción del entorno</x-base.label>
                            <x-base.textarea id="cfg-desc" wire:model="description" rows="3" placeholder="Describe el propósito de este panel..." />
                        </div>
                    </div>
                </x-shared.component-card>

                <x-shared.component-card title="Región, Moneda y Marca" desc="Configuración regional y color de acento corporativo.">
                    <div class="grid grid-cols-1 gap-5 md:grid-cols-3">
                        <div>
                            <x-base.label>Zona horaria</x-base.label>
                            <x-base.select wire:model="timezone" :options="[
                                ['value' => 'America/Lima', 'label' => '(UTC-05:00) Lima / Bogotá'],
                                ['value' => 'America/Mexico_City', 'label' => '(UTC-06:00) Ciudad de México'],
                                ['value' => 'America/New_York', 'label' => '(UTC-05:00) Nueva York'],
                                ['value' => 'Europe/Madrid', 'label' => '(UTC+01:00) Madrid'],
                            ]" />
                        </div>
                        <div>
                            <x-base.label>Idioma de la interfaz</x-base.label>
                            <x-base.select wire:model="language" :options="[
                                ['value' => 'es', 'label' => 'Español (ES)'],
                                ['value' => 'en', 'label' => 'English (US)'],
                                ['value' => 'pt', 'label' => 'Português (BR)'],
                            ]" />
                        </div>
                        <div>
                            <x-base.label>Moneda por defecto</x-base.label>
                            <x-base.select wire:model="currency" :options="[
                                ['value' => 'USD', 'label' => 'USD ($) - Dólar estadounidense'],
                                ['value' => 'PEN', 'label' => 'PEN (S/) - Sol peruano'],
                                ['value' => 'EUR', 'label' => 'EUR (€) - Euro'],
                                ['value' => 'MXN', 'label' => 'MXN ($) - Peso mexicano'],
                            ]" />
                        </div>
                    </div>

                    <div class="mt-5 border-t border-gray-100 pt-5 dark:border-gray-800">
                        <x-base.label>Color corporativo principal</x-base.label>
                        <x-base.color-picker wire:model="brandColor" :value="$brandColor" class="mt-2" />
                    </div>
                </x-shared.component-card>
            @elseif ($activeTab === 'appearance')
                <x-base.card title="Tema de la Interfaz">
                    <div x-data class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                        <button
                            type="button"
                            @click="$store.theme.set('light')"
                            :class="!$store.theme.isDark ? 'border-brand-500 bg-brand-50/40 dark:bg-brand-500/10' : 'border-gray-200 hover:border-gray-300 dark:border-gray-800 dark:hover:border-gray-700'"
                            class="group relative flex flex-col gap-3 rounded-xl border-2 p-4 text-left transition-all"
                        >
                            <div class="flex h-20 w-full overflow-hidden rounded-lg border border-gray-200 bg-gray-50">
                                <div class="w-1/4 space-y-1.5 bg-[#1D2D44] p-2">
                                    <div class="h-2 w-3/4 rounded bg-white/30"></div>
                                    <div class="h-1.5 w-full rounded bg-white/15"></div>
                                    <div class="h-1.5 w-2/3 rounded bg-white/15"></div>
                                </div>
                                <div class="flex-1 space-y-2 p-2">
                                    <div class="h-2.5 w-1/2 rounded bg-white shadow-2xs"></div>
                                    <div class="grid grid-cols-2 gap-1.5">
                                        <div class="h-8 rounded border border-gray-200 bg-white"></div>
                                        <div class="h-8 rounded border border-gray-200 bg-white"></div>
                                    </div>
                                </div>
                            </div>
                            <div class="flex items-center justify-between">
                                <div class="flex items-center gap-2">
                                    <span class="flex h-7 w-7 items-center justify-center rounded-lg bg-amber-50 text-amber-600 dark:bg-amber-500/15 dark:text-amber-400">
                                        <x-lucide-sun class="h-4 w-4" />
                                    </span>
                                    <span class="text-sm font-semibold text-gray-800 dark:text-white/90">Modo Claro</span>
                                </div>
                                <span x-show="!$store.theme.isDark" class="flex h-5 w-5 items-center justify-center rounded-full bg-brand-500 text-white">
                                    <x-lucide-check class="h-3 w-3" />
                                </span>
                            </div>
                        </button>

                        <button
                            type="button"
                            @click="$store.theme.set('dark')"
                            :class="$store.theme.isDark ? 'border-brand-500 bg-brand-50/40 dark:bg-brand-500/10' : 'border-gray-200 hover:border-gray-300 dark:border-gray-800 dark:hover:border-gray-700'"
                            class="group relative flex flex-col gap-3 rounded-xl border-2 p-4 text-left transition-all"
                        >
                            <div class="flex h-20 w-full overflow-hidden rounded-lg border border-gray-800 bg-gray-900">
                                <div class="w-1/4 space-y-1.5 bg-[#0D1321] p-2">
                                    <div class="h-2 w-3/4 rounded bg-white/25"></div>
                                    <div class="h-1.5 w-full rounded bg-white/10"></div>
                                    <div class="h-1.5 w-2/3 rounded bg-white/10"></div>
                                </div>
                                <div class="flex-1 space-y-2 p-2">
                                    <div class="h-2.5 w-1/2 rounded bg-gray-800"></div>
                                    <div class="grid grid-cols-2 gap-1.5">
                                        <div class="h-8 rounded border border-gray-700 bg-gray-800"></div>
                                        <div class="h-8 rounded border border-gray-700 bg-gray-800"></div>
                                    </div>
                                </div>
                            </div>
                            <div class="flex items-center justify-between">
                                <div class="flex items-center gap-2">
                                    <span class="flex h-7 w-7 items-center justify-center rounded-lg bg-indigo-50 text-indigo-600 dark:bg-indigo-500/15 dark:text-indigo-400">
                                        <x-lucide-moon class="h-4 w-4" />
                                    </span>
                                    <span class="text-sm font-semibold text-gray-800 dark:text-white/90">Modo Oscuro</span>
                                </div>
                                <span x-show="$store.theme.isDark" x-cloak class="flex h-5 w-5 items-center justify-center rounded-full bg-brand-500 text-white">
                                    <x-lucide-check class="h-3 w-3" />
                                </span>
                            </div>
                        </button>
                    </div>
                </x-base.card>

                <x-base.card title="Navegación y Densidad">
                    <x-shared.settings-row title="Densidad de tablas" description="Espaciado vertical en tablas y listas." icon="sliders-horizontal" icon-tone="brand">
                        <div class="inline-flex items-center rounded-lg bg-gray-100 p-1 dark:bg-gray-800">
                            @foreach (['compact' => 'Compacta', 'normal' => 'Normal', 'comfortable' => 'Amplia'] as $value => $label)
                                <button
                                    type="button"
                                    wire:click="$set('density', '{{ $value }}')"
                                    class="rounded-md px-2.5 py-1 text-xs font-medium transition-all {{ $density === $value ? 'bg-white text-gray-900 shadow-theme-xs dark:bg-gray-900 dark:text-white' : 'text-gray-500 hover:text-gray-700 dark:text-gray-400 dark:hover:text-gray-200' }}"
                                >
                                    {{ $label }}
                                </button>
                            @endforeach
                        </div>
                    </x-shared.settings-row>

                    <x-shared.settings-row title="Sidebar expandido al iniciar" description="Menú lateral desplegado en escritorio." icon="panel-left" icon-tone="neutral">
                        <x-base.switch wire:model.live="sidebarExpandedByDefault" variant="soft" size="sm" :checked="$sidebarExpandedByDefault" />
                    </x-shared.settings-row>

                    <x-shared.settings-row title="Contadores en el sidebar" description="Badges numéricos de alertas pendientes." icon="bell" icon-tone="warning">
                        <x-base.switch wire:model.live="showSidebarBadges" variant="soft" size="sm" :checked="$showSidebarBadges" />
                    </x-shared.settings-row>

                    <x-shared.settings-row title="Reducir animaciones" description="Minimiza transiciones visuales." icon="sparkles" icon-tone="success">
                        <x-base.switch wire:model.live="reducedMotion" variant="soft" size="sm" :checked="$reducedMotion" />
                    </x-shared.settings-row>
                </x-base.card>

                <x-base.card title="Atajos de Teclado">
                    <div class="grid grid-cols-1 gap-3 sm:grid-cols-2">
                        <div class="flex items-center justify-between rounded-xl border border-gray-200 px-4 py-3 dark:border-gray-800">
                            <span class="inline-flex items-center gap-2 text-sm text-gray-700 dark:text-gray-300">
                                <x-lucide-keyboard class="h-4 w-4 text-gray-400" /> Paleta de comandos
                            </span>
                            <span class="inline-flex items-center gap-1">
                                <x-base.kbd>Ctrl</x-base.kbd> + <x-base.kbd>K</x-base.kbd>
                            </span>
                        </div>
                        <div class="flex items-center justify-between rounded-xl border border-gray-200 px-4 py-3 dark:border-gray-800">
                            <span class="inline-flex items-center gap-2 text-sm text-gray-700 dark:text-gray-300">
                                <x-lucide-keyboard class="h-4 w-4 text-gray-400" /> Cerrar overlays
                            </span>
                            <x-base.kbd>ESC</x-base.kbd>
                        </div>
                    </div>
                </x-base.card>
            @elseif ($activeTab === 'notifications')
                <x-base.card title="Canales de Notificación">
                    <x-shared.settings-row title="Pedidos y movimientos" description="Avisos al registrar nuevas órdenes." icon="shopping-bag" icon-tone="brand">
                        <x-base.switch wire:model.live="emailOrders" :checked="$emailOrders" size="sm" />
                    </x-shared.settings-row>
                    <x-shared.settings-row title="Alertas de inventario TI" description="Cambios a mantenimiento o stock crítico." icon="package" icon-tone="warning">
                        <x-base.switch wire:model.live="emailInventory" :checked="$emailInventory" color="warning" size="sm" />
                    </x-shared.settings-row>
                    <x-shared.settings-row title="Seguridad y accesos" description="Inicios de sesión desde dispositivos nuevos." icon="shield-alert" icon-tone="error">
                        <x-base.switch wire:model.live="emailSecurity" :checked="$emailSecurity" color="error" size="sm" />
                    </x-shared.settings-row>
                    <x-shared.settings-row title="Notificaciones Push" description="Alertas instantáneas en el navegador." icon="bell-ring" icon-tone="success">
                        <x-base.switch wire:model.live="pushAlerts" :checked="$pushAlerts" color="success" size="sm" />
                    </x-shared.settings-row>
                    <x-shared.settings-row title="Resumen periódico" description="Consolidado automático por correo." icon="mail" icon-tone="neutral">
                        <x-base.switch wire:model.live="weeklyDigest" :checked="$weeklyDigest" size="sm" />
                    </x-shared.settings-row>
                </x-base.card>

                <x-base.card title="Horario Silencioso">
                    <div class="grid grid-cols-1 gap-5 md:grid-cols-3">
                        <div>
                            <x-base.label>Frecuencia de resumen</x-base.label>
                            <x-base.select wire:model="digestFrequency" :options="[
                                ['value' => 'daily', 'label' => 'Diario (08:00 AM)'],
                                ['value' => 'weekly', 'label' => 'Semanal (Lunes)'],
                                ['value' => 'monthly', 'label' => 'Mensual (Día 1)'],
                            ]" />
                        </div>
                        <div>
                            <x-base.label for="cfg-quiet-start">Desde</x-base.label>
                            <x-base.input id="cfg-quiet-start" wire:model="quietHoursStart" type="time" />
                        </div>
                        <div>
                            <x-base.label for="cfg-quiet-end">Hasta</x-base.label>
                            <x-base.input id="cfg-quiet-end" wire:model="quietHoursEnd" type="time" />
                        </div>
                    </div>
                </x-base.card>
            @elseif ($activeTab === 'security')
                <div class="flex flex-col gap-3 rounded-2xl border border-gray-200 bg-white p-5 shadow-theme-sm dark:border-gray-800 dark:bg-white/[0.03] sm:flex-row sm:items-center sm:justify-between">
                    <div class="flex items-center gap-3.5">
                        <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl {{ $this->securityScore >= 75 ? 'bg-success-50 text-success-600 dark:bg-success-500/15 dark:text-success-400' : 'bg-warning-50 text-warning-600 dark:bg-warning-500/15 dark:text-warning-400' }}">
                            <x-lucide-shield-check class="h-5 w-5" />
                        </div>
                        <div>
                            <div class="flex items-center gap-2">
                                <p class="text-sm font-semibold text-gray-800 dark:text-white/90">Nivel de protección: {{ $this->securityScore }}%</p>
                                <x-base.badge :color="$this->securityScore >= 75 ? 'success' : 'warning'" variant="light" size="sm">
                                    {{ $this->securityScore >= 75 ? 'Óptimo' : 'Mejorable' }}
                                </x-base.badge>
                            </div>
                            <p class="text-xs text-gray-500 dark:text-gray-400">
                                {{ $twoFactorEnabled ? '2FA activo' : 'Activa 2FA para alcanzar 100%' }}
                            </p>
                        </div>
                    </div>

                    <div class="w-full sm:w-44">
                        <x-base.progress-bar :value="$this->securityScore" :color="$this->securityScore >= 75 ? 'success' : 'warning'" size="sm" />
                    </div>
                </div>

                <x-base.card title="Contraseña y Acceso">
                    <div class="grid grid-cols-1 gap-5 md:grid-cols-2">
                        <div>
                            <x-base.label>Contraseña actual</x-base.label>
                            <x-base.password-input wire:model="currentPassword" placeholder="••••••••" />
                        </div>
                        <div>
                            <x-base.label>Nueva contraseña</x-base.label>
                            <x-base.password-input wire:model="newPassword" placeholder="Mínimo 8 caracteres" />
                        </div>
                    </div>
                    @error('newPassword') <p class="mt-2 text-xs text-error-500">{{ $message }}</p> @enderror

                    <div class="mt-4 flex justify-end">
                        <x-base.button size="sm" variant="outline" wire:click="updatePassword" :disabled="!$currentPassword || strlen($newPassword) < 8">
                            <x-lucide-key-round class="h-3.5 w-3.5" /> Actualizar contraseña
                        </x-base.button>
                    </div>

                    <div class="mt-5 border-t border-gray-100 pt-2 dark:border-gray-800">
                        <x-shared.settings-row title="Autenticación en dos pasos (2FA)" description="Código OTP de 6 dígitos al iniciar sesión." icon="smartphone" icon-tone="success">
                            <x-base.switch wire:model.live="twoFactorEnabled" :checked="$twoFactorEnabled" color="success" size="sm" />
                        </x-shared.settings-row>

                        @if ($twoFactorEnabled)
                            <div class="my-3 rounded-xl border border-brand-200 bg-brand-50/40 p-4 dark:border-brand-500/30 dark:bg-brand-500/10">
                                <p class="mb-2 text-xs font-medium text-gray-700 dark:text-gray-300">Código de verificación 2FA:</p>
                                <x-base.otp-input :length="6" />
                            </div>
                        @endif

                        <x-shared.settings-row title="Contraseñas robustas" description="Exige mayúsculas, números y símbolos." icon="lock" icon-tone="brand">
                            <x-base.switch wire:model.live="requireStrongPasswords" :checked="$requireStrongPasswords" size="sm" />
                        </x-shared.settings-row>
                    </div>
                </x-base.card>

                <x-base.card title="Sesión y Red">
                    <div class="space-y-5">
                        <div class="flex items-start gap-3">
                            <div class="mt-0.5 flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-gray-100 text-gray-600 dark:bg-gray-800 dark:text-gray-300">
                                <x-lucide-clock class="h-4 w-4" />
                            </div>
                            <div class="min-w-0 flex-1">
                                <x-base.slider wire:model="sessionTimeout" label="Expiración por inactividad" :value="$sessionTimeout" :min="15" :max="240" :step="15" unit=" min" />
                            </div>
                        </div>

                        <div class="flex items-start gap-3 border-t border-gray-100 pt-5 dark:border-gray-800">
                            <div class="mt-6 flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-brand-50 text-brand-600 dark:bg-brand-500/15 dark:text-brand-400">
                                <x-lucide-globe class="h-4 w-4" />
                            </div>
                            <div class="min-w-0 flex-1">
                                <x-base.label>Lista blanca de IPs (Enter para agregar)</x-base.label>
                                <x-base.tag-input :tags="$allowedIps" placeholder="Ej. 192.168.10.0/24" />
                            </div>
                        </div>
                    </div>
                </x-base.card>

                <x-base.card title="Sesiones Activas">
                    <div class="divide-y divide-gray-100 rounded-xl border border-gray-200 dark:divide-gray-800 dark:border-gray-800">
                        @foreach ($sessions as $session)
                            <div class="flex flex-wrap items-center justify-between gap-3 px-4 py-3">
                                <div class="flex items-center gap-3">
                                    <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-gray-100 text-gray-600 dark:bg-gray-800 dark:text-gray-300">
                                        @if (str_contains($session['device'], 'macOS'))
                                            <x-lucide-laptop class="h-4 w-4" />
                                        @else
                                            <x-lucide-monitor class="h-4 w-4" />
                                        @endif
                                    </div>
                                    <div>
                                        <div class="flex items-center gap-2">
                                            <p class="text-sm font-medium text-gray-800 dark:text-white/90">{{ $session['device'] }}</p>
                                            @if ($session['current'])
                                                <x-base.badge color="success" variant="light" size="sm">Actual</x-base.badge>
                                            @endif
                                        </div>
                                        <p class="text-xs text-gray-500 dark:text-gray-400">
                                            {{ $session['location'] }} · {{ $session['ip'] }} · {{ $session['lastActive'] }}
                                        </p>
                                    </div>
                                </div>

                                @if (! $session['current'])
                                    <x-base.button size="sm" variant="outline" wire:click="revokeSession('{{ $session['id'] }}')">
                                        <x-lucide-log-out class="h-3.5 w-3.5" /> Cerrar
                                    </x-base.button>
                                @endif
                            </div>
                        @endforeach
                    </div>
                </x-base.card>
            @else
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
            @endif
        </div>
    </div>
</div>
