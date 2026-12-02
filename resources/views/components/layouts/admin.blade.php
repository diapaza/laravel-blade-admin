@props(['title' => null])

<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title ? $title . ' | TailAdmin Blade' : 'TailAdmin Blade' }}</title>

    <script>
        (function () {
            const saved = localStorage.getItem('theme');
            const isDark = saved === 'dark' || (!saved && window.matchMedia('(prefers-color-scheme: dark)').matches);
            document.documentElement.classList.toggle('dark', isDark);
        })();
    </script>

    @vite(['resources/css/app.css', 'resources/ts/app.ts'])
    @livewireStyles
</head>
<body class="bg-gray-50 text-gray-900 antialiased dark:bg-gray-900 dark:text-white/90">
    <div x-data class="min-h-screen xl:flex">
        @persist('sidebar')
            @include('layouts.partials.sidebar')
        @endpersist

        <!-- Mobile Backdrop -->
        <div
            x-show="$store.sidebar.isMobileOpen"
            x-cloak
            class="fixed inset-0 z-9999 bg-gray-900/50 backdrop-blur-[1px] lg:hidden"
            @click="$store.sidebar.closeMobile()"
        ></div>

        <div
            class="min-w-0 flex-1 transition-all duration-300 ease-in-out"
            :class="$store.sidebar.isExpanded || $store.sidebar.isHovered ? 'lg:ml-[290px]' : 'lg:ml-[90px]'"
        >
            @include('layouts.partials.header')

            <main class="mx-auto max-w-(--breakpoint-2xl) p-4 md:p-6">
                {{ $slot }}
            </main>
        </div>

        <x-shared.global-toast />
        <x-shared.global-dialog />
        <x-shared.global-command-palette />
    </div>

    @livewireScripts
</body>
</html>
