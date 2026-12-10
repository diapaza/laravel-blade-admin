@props(['title' => null])

<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title ? $title . ' | TailAdmin' : 'TailAdmin' }}</title>

    <script>
        (function () {
            const root = document.documentElement;
            root.setAttribute('data-app-loading', 'true');
            const saved = localStorage.getItem('theme');
            const isDark = saved === 'dark' || (!saved && window.matchMedia('(prefers-color-scheme: dark)').matches);
            root.classList.toggle('dark', isDark);
            try {
                if (localStorage.getItem('tailadmin-sidebar-expanded') === 'false') {
                    root.setAttribute('data-sidebar-collapsed', 'true');
                }
            } catch (e) {}
        })();
    </script>

    @vite(['resources/css/app.css', 'resources/ts/app.ts'])
</head>
<body class="bg-gray-50 text-gray-900 antialiased dark:bg-gray-900 dark:text-white/90">
    <x-shared.page-loader />

    <div x-data class="min-h-screen xl:flex">
        @include('layouts.partials.sidebar')

        <!-- Mobile Backdrop -->
        <div
            x-show="$store.sidebar.isMobileOpen"
            x-cloak
            class="fixed inset-0 z-9999 bg-gray-900/50 backdrop-blur-[1px] lg:hidden"
            @click="$store.sidebar.closeMobile()"
        ></div>

        <div
            data-main-shell
            data-shell-transition
            class="min-w-0 flex-1 transition-all duration-300 ease-in-out lg:ml-[290px]"
            :class="{
                'lg:ml-[290px]': $store.sidebar.isExpanded || $store.sidebar.isHovered,
                'lg:ml-[90px]': !$store.sidebar.isExpanded && !$store.sidebar.isHovered,
            }"
        >
            @include('layouts.partials.header')

            <main class="mx-auto max-w-(--breakpoint-2xl) p-4 md:p-6">
                {{ $slot }}
            </main>
        </div>

        <x-shared.global-toast />
        <x-shared.global-command-palette />
    </div>
</body>
</html>
