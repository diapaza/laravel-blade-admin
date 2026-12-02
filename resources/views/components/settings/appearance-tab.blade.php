@props([
    'density' => 'normal',
    'sidebarExpandedByDefault' => true,
    'showSidebarBadges' => true,
    'reducedMotion' => false,
])

<div class="space-y-6">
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
</div>
