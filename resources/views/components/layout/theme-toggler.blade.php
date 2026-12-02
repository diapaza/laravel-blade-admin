<button
    type="button"
    aria-label="Cambiar tema"
    class="header-icon-button"
    @click="$store.theme.toggle()"
>
    <x-lucide-sun class="hidden h-4 w-4 dark:block lg:h-5 lg:w-5" />
    <x-lucide-moon class="h-4 w-4 dark:hidden lg:h-5 lg:w-5" />
</button>
