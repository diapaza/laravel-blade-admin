<div x-data="{ show: false }" class="relative">
    <input
        :type="show ? 'text' : 'password'"
        {{ $attributes->merge(['class' => 'h-11 w-full rounded-lg border border-gray-300 bg-transparent py-2.5 pl-4 pr-11 text-sm text-gray-800 shadow-theme-xs placeholder:text-gray-400 focus:border-brand-300 focus:outline-hidden focus:ring-3 focus:ring-brand-500/10 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:placeholder:text-white/30 dark:focus:border-brand-800']) }}
    />
    <button
        type="button"
        class="absolute right-3.5 top-1/2 -translate-y-1/2 text-gray-500 hover:text-gray-700 dark:text-gray-400 dark:hover:text-gray-200"
        @click="show = !show"
    >
        <x-lucide-eye-off x-show="!show" class="h-4 w-4" />
        <x-lucide-eye x-show="show" x-cloak class="h-4 w-4" />
    </button>
</div>
