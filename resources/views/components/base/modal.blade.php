@props([
    'title' => '',
    'size' => 'md',
    'state' => 'open',
    'closeOnBackdrop' => true,
])

@php
    $maxW = match ($size) {
        'sm' => 'max-w-md',
        'lg' => 'max-w-4xl',
        'xl' => 'max-w-6xl',
        'fullscreen' => 'max-w-full',
        default => 'max-w-2xl',
    };
@endphp

<div
    x-show="{{ $state }}"
    x-cloak
    x-effect="document.documentElement.classList.toggle('overflow-hidden', {{ $state }})"
    x-transition.opacity.duration.150ms
    {{ $attributes->merge(['class' => 'fixed inset-0 z-99999 flex items-center justify-center p-4']) }}
    role="dialog"
    aria-modal="true"
    @keydown.escape.window="{{ $state }} = false"
>
    <div
        class="absolute inset-0 bg-black/40 backdrop-blur-sm"
        @if ($closeOnBackdrop) @click="{{ $state }} = false" @endif
    ></div>

    <div class="relative w-full {{ $maxW }} xl:p-10">
        <div class="mx-auto overflow-hidden rounded-2xl bg-white p-6 shadow-theme-xl dark:bg-gray-900">
            @if ($title || isset($header))
                <header class="mb-4 flex items-center justify-between gap-4">
                    <div>
                        @if ($title)
                            <h3 class="text-lg font-semibold text-gray-800 dark:text-white/90">{{ $title }}</h3>
                        @endif
                        @isset($header)
                            {{ $header }}
                        @endisset
                    </div>
                    <button
                        type="button"
                        aria-label="Cerrar"
                        class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full text-gray-400 transition-colors hover:bg-gray-100 hover:text-gray-700 dark:hover:bg-white/10 dark:hover:text-white"
                        @click="{{ $state }} = false"
                    >
                        <x-lucide-x class="h-5 w-5" />
                    </button>
                </header>
            @endif

            <main class="text-sm text-gray-600 dark:text-gray-300">
                {{ $slot }}
            </main>

            @if (isset($footer) || isset($actions))
                <footer class="mt-6 border-t border-gray-100 pt-4 dark:border-gray-800">
                    <div class="flex flex-wrap items-center justify-end gap-3">
                        @isset($footer)
                            {{ $footer }}
                        @endisset
                        @isset($actions)
                            {{ $actions }}
                        @endisset
                    </div>
                </footer>
            @endif
        </div>
    </div>
</div>
