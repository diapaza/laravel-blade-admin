<div class="flex items-center">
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
            aria-label="Abrir búsqueda rápida (Ctrl+K)"
            @click="$store.commandPalette.open()"
        >
            <span class="inline-flex items-center gap-2">
                <x-lucide-search class="h-3.5 w-3.5" />
                <span class="text-xs font-normal">Buscar...</span>
            </span>
            <x-base.kbd>Ctrl+K</x-base.kbd>
        </x-base.button>
    </div>
</div>
