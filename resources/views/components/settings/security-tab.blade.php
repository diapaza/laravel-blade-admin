<div class="space-y-6">
    <div class="flex flex-col gap-3 rounded-2xl border border-gray-200 bg-white p-5 shadow-theme-sm dark:border-gray-800 dark:bg-white/[0.03] sm:flex-row sm:items-center sm:justify-between">
        <div class="flex items-center gap-3.5">
            <div
                class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl"
                :class="securityScore >= 75 ? 'bg-success-50 text-success-600 dark:bg-success-500/15 dark:text-success-400' : 'bg-warning-50 text-warning-600 dark:bg-warning-500/15 dark:text-warning-400'"
            >
                <x-lucide-shield-check class="h-5 w-5" />
            </div>
            <div>
                <div class="flex items-center gap-2">
                    <p class="text-sm font-semibold text-gray-800 dark:text-white/90" x-text="`Nivel de protección: ${securityScore}%`"></p>
                    <span
                        class="inline-flex items-center justify-center rounded-full px-2.5 py-0.5 text-theme-xs font-medium"
                        :class="securityScore >= 75 ? 'bg-success-50 text-success-600 dark:bg-success-500/15 dark:text-success-500' : 'bg-warning-50 text-warning-600 dark:bg-warning-500/15 dark:text-orange-400'"
                        x-text="securityScore >= 75 ? 'Óptimo' : 'Mejorable'"
                    ></span>
                </div>
                <p class="text-xs text-gray-500 dark:text-gray-400" x-text="values.twoFactorEnabled ? '2FA activo' : 'Activa 2FA para alcanzar 100%'"></p>
            </div>
        </div>

        <div class="w-full sm:w-44">
            <div class="h-1.5 w-full overflow-hidden rounded-full bg-gray-200 dark:bg-gray-800" role="progressbar" :aria-valuenow="securityScore" aria-valuemin="0" aria-valuemax="100">
                <div
                    class="h-full rounded-full transition-all duration-300"
                    :class="securityScore >= 75 ? 'bg-success-500' : 'bg-warning-500'"
                    :style="`width: ${securityScore}%`"
                ></div>
            </div>
        </div>
    </div>

    <x-base.card title="Contraseña y Acceso">
        <div class="grid grid-cols-1 gap-5 md:grid-cols-2">
            <div>
                <x-base.label>Contraseña actual</x-base.label>
                <x-base.password-input x-model="currentPassword" placeholder="••••••••" />
                <p x-show="passwordErrors.currentPassword" x-text="passwordErrors.currentPassword" class="mt-1 text-xs text-error-500"></p>
            </div>
            <div>
                <x-base.label>Nueva contraseña</x-base.label>
                <x-base.password-input x-model="newPassword" placeholder="Mínimo 8 caracteres" />
                <p x-show="passwordErrors.newPassword" x-text="passwordErrors.newPassword" class="mt-1 text-xs text-error-500"></p>
            </div>
        </div>

        <div class="mt-4 flex justify-end">
            <x-base.button size="sm" variant="outline" @click="updatePassword()">
                <x-lucide-key-round class="h-3.5 w-3.5" /> Actualizar contraseña
            </x-base.button>
        </div>

        <div class="mt-5 border-t border-gray-100 pt-2 dark:border-gray-800">
            <x-shared.settings-row title="Autenticación en dos pasos (2FA)" description="Código OTP de 6 dígitos al iniciar sesión." icon="smartphone" icon-tone="success">
                <x-base.switch x-model="values.twoFactorEnabled" @change="markDirty()" color="success" size="sm" />
            </x-shared.settings-row>

            <div x-show="values.twoFactorEnabled" x-cloak class="my-3 rounded-xl border border-brand-200 bg-brand-50/40 p-4 dark:border-brand-500/30 dark:bg-brand-500/10">
                <p class="mb-2 text-xs font-medium text-gray-700 dark:text-gray-300">Código de verificación 2FA:</p>
                <x-base.otp-input :length="6" />
            </div>

            <x-shared.settings-row title="Contraseñas robustas" description="Exige mayúsculas, números y símbolos." icon="lock" icon-tone="brand">
                <x-base.switch x-model="values.requireStrongPasswords" @change="markDirty()" size="sm" />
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
                    <x-base.slider x-model="values.sessionTimeout" @input="markDirty()" label="Expiración por inactividad" :min="15" :max="240" :step="15" unit=" min" />
                </div>
            </div>

            <div class="flex items-start gap-3 border-t border-gray-100 pt-5 dark:border-gray-800">
                <div class="mt-6 flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-brand-50 text-brand-600 dark:bg-brand-500/15 dark:text-brand-400">
                    <x-lucide-globe class="h-4 w-4" />
                </div>
                <div class="min-w-0 flex-1">
                    <x-base.label>Lista blanca de IPs (Enter para agregar)</x-base.label>
                    <x-base.tag-input x-model="values.allowedIps" placeholder="Ej. 192.168.10.0/24" />
                </div>
            </div>
        </div>
    </x-base.card>

    <x-base.card title="Sesiones Activas">
        <div class="divide-y divide-gray-100 rounded-xl border border-gray-200 dark:divide-gray-800 dark:border-gray-800">
            <template x-for="session in sessions" :key="session.id">
                <div class="flex flex-wrap items-center justify-between gap-3 px-4 py-3">
                    <div class="flex items-center gap-3">
                        <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-gray-100 text-gray-600 dark:bg-gray-800 dark:text-gray-300">
                            <x-lucide-laptop x-show="session.device.includes('macOS')" class="h-4 w-4" />
                            <x-lucide-monitor x-show="!session.device.includes('macOS')" class="h-4 w-4" />
                        </div>
                        <div>
                            <div class="flex items-center gap-2">
                                <p class="text-sm font-medium text-gray-800 dark:text-white/90" x-text="session.device"></p>
                                <span x-show="session.current">
                                    <x-base.badge color="success" variant="light" size="sm">Actual</x-base.badge>
                                </span>
                            </div>
                            <p class="text-xs text-gray-500 dark:text-gray-400" x-text="`${session.location} · ${session.ip} · ${session.lastActive}`"></p>
                        </div>
                    </div>

                    <x-base.button x-show="!session.current" size="sm" variant="outline" @click="revokeSession(session.id)">
                        <x-lucide-log-out class="h-3.5 w-3.5" /> Cerrar
                    </x-base.button>
                </div>
            </template>
        </div>
    </x-base.card>
</div>
