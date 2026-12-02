@props(['title' => '', 'size' => 'md'])

@php
    $maxW = match ($size) {
        'sm' => 'max-w-sm',
        'lg' => 'max-w-2xl',
        default => 'max-w-lg',
    };
@endphp

<div
    x-show="open"
    x-cloak
    class="fixed inset-0 z-99999 flex items-center justify-center bg-gray-900/50 p-4 backdrop-blur-[2px]"
    @click.self="open = false"
    @keydown.escape.window="open = false"
>
    <div class="w-full rounded-2xl border border-gray-200 bg-white p-6 shadow-theme-xl dark:border-gray-800 dark:bg-gray-900 {{ $maxW }}">
        <div class="mb-4 flex items-center justify-between gap-4">
            <h3 class="text-lg font-semibold text-gray-800 dark:text-white/90">{{ $title }}</h3>
            <button type="button" class="rounded-full p-1.5 text-gray-400 hover:bg-gray-100 dark:hover:bg-white/10" @click="open = false">
                <x-lucide-x class="h-5 w-5" />
            </button>
        </div>
        <div class="text-sm text-gray-600 dark:text-gray-300">{{ $slot }}</div>
        @isset($actions)
            <div class="mt-6 flex justify-end gap-3">{{ $actions }}</div>
        @endisset
    </div>
</div>
