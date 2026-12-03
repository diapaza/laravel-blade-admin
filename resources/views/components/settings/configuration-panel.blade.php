@php
    $configPayload = [
        'defaults' => \App\Data\ConfigurationData::defaults(),
        'sessions' => \App\Data\ConfigurationData::sessions(),
    ];

    $tabs = [
        ['id' => 'general', 'label' => 'General', 'icon' => 'building-2'],
        ['id' => 'appearance', 'label' => 'Apariencia', 'icon' => 'palette'],
        ['id' => 'notifications', 'label' => 'Notificaciones', 'icon' => 'bell'],
        ['id' => 'security', 'label' => 'Seguridad', 'icon' => 'shield-check'],
        ['id' => 'integrations', 'label' => 'Integraciones y API', 'icon' => 'webhook'],
    ];
@endphp

<div x-data="configurationPanel(@js($configPayload))" class="space-y-6">
    <!-- Top Action Bar -->
    <div class="flex flex-wrap items-center justify-between gap-4 rounded-2xl border border-gray-200 bg-white px-5 py-4 shadow-theme-sm dark:border-gray-800 dark:bg-white/[0.03]">
        <div class="flex items-center gap-3.5">
            <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-brand-50 text-brand-600 dark:bg-brand-500/15 dark:text-brand-400">
                <x-lucide-settings class="h-5 w-5" />
            </div>
            <div>
                <div class="flex items-center gap-2.5">
                    <h2 class="text-base font-semibold text-gray-800 dark:text-white/90">Configuración del Sistema</h2>
                    <span x-show="isDirty" x-cloak>
                        <x-base.badge color="warning" variant="light" size="sm">Sin guardar</x-base.badge>
                    </span>
                    <span x-show="!isDirty">
                        <x-base.badge color="success" variant="light" size="sm">Sincronizado</x-base.badge>
                    </span>
                </div>
                <p class="mt-0.5 text-xs text-gray-500 dark:text-gray-400">
                    Organización, apariencia, alertas, seguridad e integraciones API.
                </p>
            </div>
        </div>

        <div x-data="{ open: false }" class="relative inline-flex" @click.outside="open = false">
            <button
                type="button"
                @click="save()"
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
                <button type="button" @click="exportJson(); open = false" class="flex w-full items-center gap-2 rounded-lg px-3 py-2 text-left text-xs font-medium text-gray-700 hover:bg-gray-100 dark:text-gray-300 dark:hover:bg-white/5">
                    <x-lucide-download class="h-3.5 w-3.5" /> Exportar JSON
                </button>
                <button type="button" @click="resetDefaults(); open = false" class="flex w-full items-center gap-2 rounded-lg px-3 py-2 text-left text-xs font-medium text-error-600 hover:bg-error-50 dark:text-error-400 dark:hover:bg-error-500/10">
                    <x-lucide-rotate-ccw class="h-3.5 w-3.5" /> Restablecer valores
                </button>
            </div>
        </div>
    </div>

    <div class="flex flex-col gap-6 lg:flex-row">
        <!-- Vertical tabs -->
        <div class="shrink-0 rounded-2xl border border-gray-200 bg-white p-2 dark:border-gray-800 dark:bg-white/[0.03] lg:w-60">
            <div class="flex flex-row gap-1 overflow-x-auto lg:flex-col">
                @foreach ($tabs as $tab)
                    <button
                        type="button"
                        @click="activeTab = '{{ $tab['id'] }}'"
                        :class="activeTab === '{{ $tab['id'] }}' ? 'bg-brand-50 text-brand-600 dark:bg-brand-500/15 dark:text-brand-400' : 'text-gray-600 hover:bg-gray-100 dark:text-gray-400 dark:hover:bg-white/5'"
                        class="inline-flex items-center gap-2.5 whitespace-nowrap rounded-xl px-4 py-2.5 text-sm font-medium transition-colors"
                    >
                        <x-dynamic-component :component="'lucide-' . $tab['icon']" class="h-4 w-4 shrink-0" />
                        <span>{{ $tab['label'] }}</span>
                        @if ($tab['id'] === 'security')
                            <span
                                x-show="sessions.length > 0"
                                x-text="sessions.length"
                                class="ml-auto inline-flex h-5 min-w-5 items-center justify-center rounded-full bg-brand-500/10 px-1.5 text-[11px] font-semibold text-brand-600 dark:bg-brand-500/20 dark:text-brand-400"
                            ></span>
                        @endif
                    </button>
                @endforeach
            </div>
        </div>

        <!-- Tab content -->
        <div class="min-w-0 flex-1">
            <div x-show="activeTab === 'general'">
                <x-settings.general-tab />
            </div>
            <div x-show="activeTab === 'appearance'" x-cloak>
                <x-settings.appearance-tab />
            </div>
            <div x-show="activeTab === 'notifications'" x-cloak>
                <x-settings.notifications-tab />
            </div>
            <div x-show="activeTab === 'security'" x-cloak>
                <x-settings.security-tab />
            </div>
            <div x-show="activeTab === 'integrations'" x-cloak>
                <x-settings.integrations-tab />
            </div>
        </div>
    </div>
</div>
