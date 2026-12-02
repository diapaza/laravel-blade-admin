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
<body class="bg-white text-gray-900 antialiased dark:bg-gray-900 dark:text-white/90">
    <div class="relative flex min-h-screen w-full flex-col justify-center lg:flex-row">
        <div class="flex w-full flex-1 flex-col justify-center px-6 py-10 lg:w-1/2">
            <div class="mx-auto w-full max-w-md">
                {{ $slot }}
            </div>
        </div>
        <div class="hidden w-1/2 items-center justify-center bg-[#1D2D44] p-12 text-white lg:flex">
            <div class="max-w-sm text-center">
                <img src="/images/logo/logo-dark.svg" alt="Logo" class="mx-auto mb-6 h-10" />
                <p class="text-sm text-white/75">
                    Laravel 12 + Blade + Livewire + Tailwind v4 + TypeScript — Arquitectura UI Limpia.
                </p>
            </div>
        </div>
    </div>
    <x-shared.global-toast />
    @livewireScripts
</body>
</html>
