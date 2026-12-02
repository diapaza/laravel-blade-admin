@props(['title' => '', 'subtitle' => null, 'position' => 'right'])

<div
    x-show="open"
    x-cloak
    class="fixed inset-0 z-99999 flex bg-gray-900/50 backdrop-blur-[2px] {{ $position === 'left' ? 'justify-start' : 'justify-end' }}"
    @click.self="open = false"
    @keydown.escape.window="open = false"
>
    <div class="flex h-full w-full max-w-md flex-col bg-white shadow-theme-xl dark:border-gray-800 dark:bg-gray-900">
        <div class="flex items-start justify-between gap-4 border-b border-gray-200 px-6 py-4 dark:border-gray-800">
            <div>
                <h3 class="text-lg font-semibold text-gray-800 dark:text-white/90">{{ $title }}</h3>
                @if ($subtitle)
                    <p class="mt-0.5 text-sm text-gray-500 dark:text-gray-400">{{ $subtitle }}</p>
                @endif
            </div>
            <button type="button" class="rounded-full p-1.5 text-gray-400 hover:bg-gray-100 dark:hover:bg-white/10" @click="open = false">
                <x-lucide-x class="h-5 w-5" />
            </button>
        </div>
        <div class="flex-1 overflow-y-auto px-6 py-5 custom-scrollbar">{{ $slot }}</div>
        @isset($footer)
            <div class="flex justify-end gap-3 border-t border-gray-200 px-6 py-4 dark:border-gray-800">{{ $footer }}</div>
        @endisset
    </div>
</div>
