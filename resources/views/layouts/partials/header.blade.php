<header
    x-data
    class="sticky top-0 z-9999 flex h-16 w-full items-center border-b border-gray-200 bg-white shadow-theme-md dark:border-gray-800 dark:bg-gray-900 lg:h-[72px]"
>
    <div class="flex w-full items-center justify-between gap-2 px-3 sm:px-4 lg:px-6">
        <!-- Left: Sidebar Toggle + Mobile Logo -->
        <div class="flex min-w-0 items-center gap-2 sm:gap-3">
            <button
                type="button"
                aria-label="Toggle sidebar"
                class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg border border-gray-200 text-gray-500 transition-colors hover:bg-gray-100 dark:border-gray-800 dark:text-gray-400 dark:hover:bg-gray-800 lg:h-11 lg:w-11"
                @click="$store.sidebar.toggle()"
            >
                <x-lucide-x x-show="$store.sidebar.isMobileOpen" x-cloak class="h-5 w-5" />
                <x-lucide-menu x-show="!$store.sidebar.isMobileOpen" class="h-5 w-5" />
            </button>

            <a href="/" wire:navigate class="flex shrink-0 items-center lg:hidden">
                <img class="h-8 w-8 sm:hidden" src="/images/logo/logo-icon.svg" alt="Logo" />
                <span class="hidden items-center sm:inline-flex">
                    <img class="h-7 w-auto dark:hidden" src="/images/logo/logo.svg" alt="Logo" />
                    <img class="hidden h-7 w-auto dark:block" src="/images/logo/logo-dark.svg" alt="Logo" />
                </span>
            </a>
        </div>

        <!-- Right: Single-Row Actions -->
        <div class="flex shrink-0 items-center gap-1.5 sm:gap-2.5">
            <!-- Command Palette Trigger -->
            <div class="md:hidden">
                <button
                    type="button"
                    aria-label="Abrir búsqueda rápida"
                    class="header-icon-button"
                    @click="$store.commandPalette.open()"
                >
                    <x-lucide-search class="h-4 w-4" />
                </button>
            </div>
            <div class="hidden md:block">
                <x-base.button
                    variant="outline"
                    size="sm"
                    class="gap-3 text-gray-500 dark:text-gray-400"
                    @click="$store.commandPalette.open()"
                >
                    <span class="inline-flex items-center gap-2">
                        <x-lucide-search class="h-3.5 w-3.5" />
                        <span class="text-xs font-normal">Buscar...</span>
                    </span>
                    <x-base.kbd>Ctrl+K</x-base.kbd>
                </x-base.button>
            </div>

            <!-- Theme Toggler -->
            <button
                type="button"
                aria-label="Cambiar tema"
                class="header-icon-button"
                @click="$store.theme.toggle()"
            >
                <x-lucide-sun class="hidden h-4 w-4 dark:block lg:h-5 lg:w-5" />
                <x-lucide-moon class="h-4 w-4 dark:hidden lg:h-5 lg:w-5" />
            </button>

            <!-- Notifications Dropdown -->
            <div x-data="{ open: false, unread: true }" class="relative" @click.outside="open = false">
                <button
                    type="button"
                    aria-label="Notificaciones"
                    class="header-icon-button"
                    @click="open = !open; unread = false"
                >
                    <span
                        x-show="unread"
                        class="absolute right-0.5 top-0.5 flex h-2 w-2 rounded-full bg-orange-400"
                    >
                        <span class="absolute inline-flex h-full w-full animate-ping rounded-full bg-orange-400 opacity-75"></span>
                    </span>
                    <x-lucide-bell class="h-4 w-4 lg:h-5 lg:w-5" />
                </button>

                <div
                    x-show="open"
                    x-cloak
                    class="fixed inset-x-3 top-[72px] z-50 flex max-h-[calc(100vh-88px)] flex-col rounded-2xl border border-gray-200 bg-white p-3 shadow-theme-lg dark:border-gray-800 dark:bg-gray-dark sm:absolute sm:inset-x-auto sm:right-0 sm:top-full sm:mt-3 sm:w-[340px]"
                >
                    <div class="mb-2 flex items-center justify-between border-b border-gray-100 pb-2 dark:border-gray-800">
                        <h5 class="text-sm font-semibold text-gray-800 dark:text-white/90">Notificaciones</h5>
                        <button type="button" class="text-xs text-gray-400 hover:text-gray-600" @click="open = false">Cerrar</button>
                    </div>
                    <div class="divide-y divide-gray-100 overflow-y-auto dark:divide-gray-800">
                        <div class="flex gap-3 py-2.5">
                            <x-base.avatar src="/images/user/user-01.jpg" size="small" status="online" />
                            <div class="text-xs">
                                <p class="text-gray-700 dark:text-gray-300"><strong>Carlos Pérez</strong> actualizó el inventario Zona A.</p>
                                <span class="text-gray-400">Hace 5 min</span>
                            </div>
                        </div>
                        <div class="flex gap-3 py-2.5">
                            <x-base.avatar src="/images/user/user-02.jpg" size="small" status="busy" />
                            <div class="text-xs">
                                <p class="text-gray-700 dark:text-gray-300"><strong>Ana Torres</strong> movió TI-104 a En Progreso.</p>
                                <span class="text-gray-400">Hace 22 min</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- User Menu -->
            <div x-data="{ open: false }" class="relative" @click.outside="open = false">
                <button
                    type="button"
                    aria-label="Menú de usuario"
                    class="flex items-center text-gray-700 dark:text-gray-400"
                    @click="open = !open"
                >
                    <span class="h-9 w-9 overflow-hidden rounded-full sm:mr-2.5 sm:h-10 sm:w-10">
                        <img src="/images/user/owner.jpg" alt="User" class="h-full w-full object-cover" />
                    </span>
                    <span class="mr-1 hidden font-medium text-theme-sm sm:block">Musharof</span>
                    <x-lucide-chevron-down class="hidden h-4 w-4 transition-transform sm:block" x-bind:class="open ? 'rotate-180' : ''" />
                </button>

                <div
                    x-show="open"
                    x-cloak
                    class="absolute right-0 top-full mt-3 flex w-[240px] flex-col rounded-2xl border border-gray-200 bg-white p-3 shadow-theme-lg dark:border-gray-800 dark:bg-gray-dark"
                >
                    <div class="border-b border-gray-100 pb-3 dark:border-gray-800">
                        <p class="text-sm font-medium text-gray-800 dark:text-white/90">Musharof Chowdhury</p>
                        <p class="text-xs text-gray-500 dark:text-gray-400">admin@tailadmin.local</p>
                    </div>
                    <ul class="space-y-1 py-2">
                        <li>
                            <a href="/profile" wire:navigate @click="open = false" class="flex items-center gap-2.5 rounded-lg px-3 py-2 text-sm text-gray-700 hover:bg-gray-100 dark:text-gray-300 dark:hover:bg-white/5">
                                <x-lucide-circle-user class="h-4 w-4 text-gray-400" />
                                Edit profile
                            </a>
                        </li>
                        <li>
                            <a href="/configuration" wire:navigate @click="open = false" class="flex items-center gap-2.5 rounded-lg px-3 py-2 text-sm text-gray-700 hover:bg-gray-100 dark:text-gray-300 dark:hover:bg-white/5">
                                <x-lucide-settings class="h-4 w-4 text-gray-400" />
                                Account settings
                            </a>
                        </li>
                    </ul>
                    <div class="border-t border-gray-100 pt-2 dark:border-gray-800">
                        <a href="/signin" wire:navigate class="flex items-center gap-2.5 rounded-lg px-3 py-2 text-sm text-gray-700 hover:bg-gray-100 dark:text-gray-300 dark:hover:bg-white/5">
                            <x-lucide-log-out class="h-4 w-4 text-gray-400" />
                            Sign out
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</header>
