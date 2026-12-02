@props(['title' => null])

<div x-data="{ open: false }" class="relative inline-block" @click.outside="open = false">
    <div @click="open = !open">{{ $trigger }}</div>
    <div x-show="open" x-cloak class="absolute left-0 top-full z-50 mt-2 min-w-60 rounded-xl border border-gray-200 bg-white p-4 shadow-theme-lg dark:border-gray-800 dark:bg-gray-900">
        @if ($title)
            <h4 class="mb-2 border-b border-gray-100 pb-2 text-sm font-semibold text-gray-800 dark:border-gray-800 dark:text-white/90">{{ $title }}</h4>
        @endif
        <div class="text-sm text-gray-600 dark:text-gray-300">{{ $slot }}</div>
    </div>
</div>
