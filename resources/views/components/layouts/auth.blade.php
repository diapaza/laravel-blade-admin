@props([
    'title' => null,
    'description' => null,
    'backTo' => '/',
    'backLabel' => 'Back to dashboard',
])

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
        })();
    </script>

    @vite(['resources/css/app.css', 'resources/ts/app.ts'])
</head>
<body class="bg-white text-gray-900 antialiased dark:bg-gray-900 dark:text-white/90">
    <x-shared.page-loader />
    <div class="relative z-1 bg-white p-6 dark:bg-gray-900 sm:p-0">
        <div class="relative flex min-h-screen w-full flex-col justify-center lg:h-screen lg:flex-row dark:bg-gray-900">
            <div class="flex w-full flex-1 flex-col lg:w-1/2">
                <div class="mx-auto w-full max-w-md pt-10">
                    <a
                        href="{{ $backTo }}"
                        class="inline-flex items-center text-sm text-gray-500 transition-colors hover:text-gray-700 dark:text-gray-400 dark:hover:text-gray-300"
                    >
                        <x-lucide-chevron-left class="mr-1 h-4 w-4" />
                        {{ $backLabel }}
                    </a>
                </div>

                <div class="mx-auto flex w-full max-w-md flex-1 flex-col justify-center">
                    <div class="mb-5 sm:mb-8">
                        <h1 class="mb-2 text-title-sm font-semibold text-gray-800 dark:text-white/90 sm:text-title-md">
                            {{ $title }}
                        </h1>
                        @if ($description)
                            <p class="text-sm text-gray-500 dark:text-gray-400">{{ $description }}</p>
                        @endif
                    </div>

                    {{ $slot }}
                </div>
            </div>

            <div class="relative hidden h-full w-full items-center justify-center bg-brand-950 lg:grid lg:w-1/2 dark:bg-white/5">
                <div class="relative z-1 flex max-w-xs flex-col items-center">
                    <x-shared.common-grid-shape />
                    <a href="/" class="mb-4 block">
                        <img width="231" height="48" src="/images/logo/auth-logo.svg" alt="Logo" />
                    </a>
                    <p class="text-center text-gray-400 dark:text-white/60">
                        Free and Open-Source Tailwind CSS Admin Dashboard Template
                    </p>
                </div>
            </div>
        </div>
    </div>

    <x-shared.global-toast />
</body>
</html>
