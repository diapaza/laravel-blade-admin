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
