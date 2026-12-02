@props([
    'securityScore' => 45,
    'twoFactorEnabled' => false,
    'requireStrongPasswords' => true,
    'sessionTimeout' => 60,
    'allowedIps' => [],
    'sessions' => [],
])

<div class="space-y-6">
    <div class="flex flex-col gap-3 rounded-2xl border border-gray-200 bg-white p-5 shadow-theme-sm dark:border-gray-800 dark:bg-white/[0.03] sm:flex-row sm:items-center sm:justify-between">
        <div class="flex items-center gap-3.5">
            <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl {{ $securityScore >= 75 ? 'bg-success-50 text-success-600 dark:bg-success-500/15 dark:text-success-400' : 'bg-warning-50 text-warning-600 dark:bg-warning-500/15 dark:text-warning-400' }}">
                <x-lucide-shield-check class="h-5 w-5" />
            </div>
            <div>
                <div class="flex items-center gap-2">
                    <p class="text-sm font-semibold text-gray-800 dark:text-white/90">Nivel de protección: {{ $securityScore }}%</p>
                    <x-base.badge :color="$securityScore >= 75 ? 'success' : 'warning'" variant="light" size="sm">
                        {{ $securityScore >= 75 ? 'Óptimo' : 'Mejorable' }}
                    </x-base.badge>
                </div>
                <p class="text-xs text-gray-500 dark:text-gray-400">
                    {{ $twoFactorEnabled ? '2FA activo' : 'Activa 2FA para alcanzar 100%' }}
                </p>
            </div>
        </div>

        <div class="w-full sm:w-44">
            <x-base.progress-bar :value="$securityScore" :color="$securityScore >= 75 ? 'success' : 'warning'" size="sm" />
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
            <x-base.button size="sm" variant="outline" wire:click="updatePassword">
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
</div>
