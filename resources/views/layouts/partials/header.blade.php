@php
    $notifications = [
        ['image' => '/images/user/user-02.jpg', 'name' => 'Terry Franci', 'action' => 'requests permission to change', 'project' => 'Project - Nganter App', 'type' => 'Project', 'time' => '5 min ago', 'status' => 'online'],
        ['image' => '/images/user/user-03.jpg', 'name' => 'Terry Franci', 'action' => 'requests permission to change', 'project' => 'Project - Nganter App', 'type' => 'Project', 'time' => '5 min ago', 'status' => 'offline'],
        ['image' => '/images/user/user-04.jpg', 'name' => 'Terry Franci', 'action' => 'requests permission to change', 'project' => 'Project - Nganter App', 'type' => 'Project', 'time' => '5 min ago', 'status' => 'online'],
        ['image' => '/images/user/user-05.jpg', 'name' => 'Terry Franci', 'action' => 'requests permission to change', 'project' => 'Project - Nganter App', 'type' => 'Project', 'time' => '5 min ago', 'status' => 'online'],
        ['image' => '/images/user/user-06.jpg', 'name' => 'Terry Franci', 'action' => 'requests permission to change', 'project' => 'Project - Nganter App', 'type' => 'Project', 'time' => '5 min ago', 'status' => 'offline'],
        ['image' => '/images/user/user-07.jpg', 'name' => 'Terry Franci', 'action' => 'requests permission to change', 'project' => 'Project - Nganter App', 'type' => 'Project', 'time' => '5 min ago', 'status' => 'online'],
        ['image' => '/images/user/user-08.jpg', 'name' => 'Terry Franci', 'action' => 'requests permission to change', 'project' => 'Project - Nganter App', 'type' => 'Project', 'time' => '5 min ago', 'status' => 'online'],
        ['image' => '/images/user/user-09.jpg', 'name' => 'Terry Franci', 'action' => 'requests permission to change', 'project' => 'Project - Nganter App', 'type' => 'Project', 'time' => '5 min ago', 'status' => 'online'],
    ];
@endphp

<header
    x-data
    class="sticky top-0 z-99999 flex h-16 w-full items-center border-b border-gray-200 bg-white shadow-theme-md dark:border-gray-800 dark:bg-gray-900 lg:h-[72px]"
>
    <div class="flex w-full items-center justify-between gap-2 px-3 sm:px-4 lg:px-6">
        <!-- Left: Sidebar Toggle + Mobile Logo -->
        <div class="flex min-w-0 items-center gap-2 sm:gap-3">
            <button
                type="button"
                aria-label="Toggle sidebar"
                class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg border border-gray-200 text-gray-500 transition-colors hover:bg-gray-100 dark:border-gray-800 dark:text-gray-400 dark:hover:bg-gray-800 lg:h-11 lg:w-11"
                :class="$store.sidebar.isMobileOpen ? 'bg-gray-100 dark:bg-gray-800 lg:bg-transparent dark:lg:bg-transparent' : ''"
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
            <div x-data="{ open: false, notifying: true }" class="relative" @click.outside="open = false">
                <button
                    type="button"
                    aria-label="Notificaciones"
                    class="header-icon-button"
                    @click="open = !open; notifying = false"
                >
                    <span x-show="notifying" class="absolute right-0.5 top-0.5 z-1 flex h-2 w-2 rounded-full bg-orange-400">
                        <span class="absolute -z-1 inline-flex h-full w-full animate-ping rounded-full bg-orange-400 opacity-75"></span>
                    </span>
                    <x-lucide-bell class="h-4 w-4 lg:h-5 lg:w-5" />
                </button>

                <div
                    x-show="open"
                    x-cloak
                    class="fixed inset-x-3 top-[72px] z-50 flex max-h-[calc(100vh-88px)] flex-col rounded-2xl border border-gray-200 bg-white p-3 shadow-theme-lg dark:border-gray-800 dark:bg-gray-dark sm:absolute sm:inset-x-auto sm:right-0 sm:top-full sm:mt-3 sm:h-[480px] sm:w-[360px]"
                >
                    <div class="mb-3 flex items-center justify-between border-b border-gray-100 pb-3 dark:border-gray-800">
                        <h5 class="text-lg font-semibold text-gray-800 dark:text-white/90">Notification</h5>
                        <button
                            type="button"
                            aria-label="Cerrar notificaciones"
                            class="flex h-9 w-9 items-center justify-center rounded-full text-gray-400 hover:bg-gray-100 hover:text-gray-700 dark:hover:bg-white/10"
                            @click="open = false"
                        >
                            <x-lucide-x class="h-4 w-4" />
                        </button>
                    </div>

                    <ul class="custom-scrollbar flex h-auto flex-col overflow-y-auto">
                        @foreach ($notifications as $notification)
                            <li>
                                <a
                                    href="#"
                                    @click.prevent="open = false"
                                    class="flex gap-3 rounded-lg border-b border-gray-100 px-4.5 py-3 hover:bg-gray-100 dark:border-gray-800 dark:hover:bg-white/5"
                                >
                                    <span class="relative z-1 block h-10 w-full max-w-10 rounded-full">
                                        <img src="{{ $notification['image'] }}" alt="User" class="overflow-hidden rounded-full" />
                                        <span class="absolute bottom-0 right-0 z-10 h-2.5 w-full max-w-2.5 rounded-full border-[1.5px] border-white dark:border-gray-900 {{ $notification['status'] === 'online' ? 'bg-success-500' : 'bg-error-500' }}"></span>
                                    </span>
                                    <span class="block">
                                        <span class="mb-1.5 block text-theme-sm text-gray-500 dark:text-gray-400">
                                            <span class="font-medium text-gray-800 dark:text-white/90">{{ $notification['name'] }}</span>
                                            {{ $notification['action'] }}
                                            <span class="font-medium text-gray-800 dark:text-white/90">{{ $notification['project'] }}</span>
                                        </span>
                                        <span class="flex items-center gap-2 text-theme-xs text-gray-500 dark:text-gray-400">
                                            <span>{{ $notification['type'] }}</span>
                                            <span class="h-1 w-1 rounded-full bg-gray-400"></span>
                                            <span>{{ $notification['time'] }}</span>
                                        </span>
                                    </span>
                                </a>
                            </li>
                        @endforeach
                    </ul>

                    <a
                        href="#"
                        @click.prevent="open = false"
                        class="mt-3 flex justify-center rounded-lg border border-gray-300 bg-white p-3 text-theme-sm font-medium text-gray-700 shadow-theme-xs hover:bg-gray-50 hover:text-gray-800 dark:border-gray-700 dark:bg-gray-800 dark:text-gray-400 dark:hover:bg-white/[0.03] dark:hover:text-gray-200"
                    >
                        View All Notification
                    </a>
                </div>
            </div>

            <!-- User Menu -->
            <div x-data="{ open: false }" class="relative" @click.outside="open = false">
                <button
                    type="button"
                    aria-label="Menú de usuario"
                    class="flex items-center text-gray-700 dark:text-gray-400"
                    @click.prevent="open = !open"
                >
                    <span class="h-9 w-9 overflow-hidden rounded-full sm:mr-2.5 sm:h-10 sm:w-10">
                        <img src="/images/user/owner.jpg" alt="User" class="h-full w-full object-cover" />
                    </span>
                    <span class="mr-1 hidden text-theme-sm font-medium sm:block">Musharof</span>
                    <x-lucide-chevron-down class="hidden h-4 w-4 transition-transform sm:block" x-bind:class="open ? 'rotate-180' : ''" />
                </button>

                <div
                    x-show="open"
                    x-cloak
                    class="absolute right-0 top-full mt-3 flex w-[250px] flex-col rounded-2xl border border-gray-200 bg-white p-3 shadow-theme-lg dark:border-gray-800 dark:bg-gray-dark sm:w-[260px]"
                >
                    <div>
                        <span class="block text-theme-sm font-medium text-gray-700 dark:text-gray-400">Musharof Chowdhury</span>
                        <span class="mt-0.5 block text-theme-xs text-gray-500 dark:text-gray-400">randomuser@pimjo.com</span>
                    </div>

                    <ul class="flex flex-col gap-1 border-b border-gray-200 pb-3 pt-4 dark:border-gray-800">
                        <li>
                            <a href="/profile" wire:navigate @click="open = false" class="group flex items-center gap-3 rounded-lg px-3 py-2 text-theme-sm font-medium text-gray-700 hover:bg-gray-100 hover:text-gray-700 dark:text-gray-400 dark:hover:bg-white/5 dark:hover:text-gray-300">
                                <x-lucide-circle-user class="text-gray-500 group-hover:text-gray-700 dark:group-hover:text-gray-300" />
                                Edit profile
                            </a>
                        </li>
                        <li>
                            <a href="/configuration" wire:navigate @click="open = false" class="group flex items-center gap-3 rounded-lg px-3 py-2 text-theme-sm font-medium text-gray-700 hover:bg-gray-100 hover:text-gray-700 dark:text-gray-400 dark:hover:bg-white/5 dark:hover:text-gray-300">
                                <x-lucide-settings class="text-gray-500 group-hover:text-gray-700 dark:group-hover:text-gray-300" />
                                Account settings
                            </a>
                        </li>
                        <li>
                            <a href="/profile" wire:navigate @click="open = false" class="group flex items-center gap-3 rounded-lg px-3 py-2 text-theme-sm font-medium text-gray-700 hover:bg-gray-100 hover:text-gray-700 dark:text-gray-400 dark:hover:bg-white/5 dark:hover:text-gray-300">
                                <x-lucide-info class="text-gray-500 group-hover:text-gray-700 dark:group-hover:text-gray-300" />
                                Support
                            </a>
                        </li>
                    </ul>

                    <a href="/signin" wire:navigate @click="open = false" class="group mt-3 flex items-center gap-3 rounded-lg px-3 py-2 text-theme-sm font-medium text-gray-700 hover:bg-gray-100 hover:text-gray-700 dark:text-gray-400 dark:hover:bg-white/5 dark:hover:text-gray-300">
                        <x-lucide-log-out class="text-gray-500 group-hover:text-gray-700 dark:group-hover:text-gray-300" />
                        Sign out
                    </a>
                </div>
            </div>
        </div>
    </div>
</header>
