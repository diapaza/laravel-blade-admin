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

            <x-layout.header-logo />
        </div>

        <!-- Right: Single-Row Actions -->
        <div class="flex shrink-0 items-center gap-1.5 sm:gap-2.5">
            <x-layout.command-palette-trigger />
            <x-layout.theme-toggler />
            <x-layout.notification-menu />
            <x-layout.user-menu />
        </div>
    </div>
</header>
