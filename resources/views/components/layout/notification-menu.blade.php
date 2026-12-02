@php $notifications = \App\Data\NotificationData::all(); @endphp

<div x-data="{ open: false, notifying: true }" class="relative" @click.outside="open = false">
    <button
        type="button"
        aria-label="Notificaciones"
        class="header-icon-button"
        @click="open = !open; notifying = false"
    >
        <span x-show="notifying" class="absolute right-0.5 top-0.5 z-1 flex h-2 w-2 rounded-full bg-orange-400">
            <span class="absolute -z-1 inline-flex h-full w-full animate-ping rounded-full bg-orange-400 opacity-75"></span>
        </span>
        <x-lucide-bell class="h-4 w-4 lg:h-5 lg:w-5" />
    </button>

    <div
        x-show="open"
        x-cloak
        class="fixed inset-x-3 top-[72px] z-50 flex max-h-[calc(100vh-88px)] flex-col rounded-2xl border border-gray-200 bg-white p-3 shadow-theme-lg dark:border-gray-800 dark:bg-gray-dark sm:absolute sm:inset-x-auto sm:right-0 sm:top-full sm:mt-3 sm:h-[480px] sm:w-[360px]"
    >
        <div class="mb-3 flex items-center justify-between border-b border-gray-100 pb-3 dark:border-gray-800">
            <h5 class="text-lg font-semibold text-gray-800 dark:text-white/90">Notification</h5>
            <x-base.close-button aria-label="Cerrar notificaciones" @click="open = false" />
        </div>

        <ul class="custom-scrollbar flex h-auto flex-col overflow-y-auto">
            @foreach ($notifications as $notification)
                <li>
                    <a
                        href="#"
                        @click.prevent="open = false"
                        class="flex gap-3 rounded-lg border-b border-gray-100 px-4.5 py-3 hover:bg-gray-100 dark:border-gray-800 dark:hover:bg-white/5"
                    >
                        <span class="relative z-1 block h-10 w-full max-w-10 rounded-full">
                            <img src="{{ $notification['image'] }}" alt="User" class="overflow-hidden rounded-full" />
                            <span class="absolute bottom-0 right-0 z-10 h-2.5 w-full max-w-2.5 rounded-full border-[1.5px] border-white dark:border-gray-900 {{ $notification['status'] === 'online' ? 'bg-success-500' : 'bg-error-500' }}"></span>
                        </span>
                        <span class="block">
                            <span class="mb-1.5 block text-theme-sm text-gray-500 dark:text-gray-400">
                                <span class="font-medium text-gray-800 dark:text-white/90">{{ $notification['name'] }}</span>
                                {{ $notification['action'] }}
                                <span class="font-medium text-gray-800 dark:text-white/90">{{ $notification['project'] }}</span>
                            </span>
                            <span class="flex items-center gap-2 text-theme-xs text-gray-500 dark:text-gray-400">
                                <span>{{ $notification['type'] }}</span>
                                <span class="h-1 w-1 rounded-full bg-gray-400"></span>
                                <span>{{ $notification['time'] }}</span>
                            </span>
                        </span>
                    </a>
                </li>
            @endforeach
        </ul>

        <a
            href="#"
            @click.prevent="open = false"
            class="mt-3 flex justify-center rounded-lg border border-gray-300 bg-white p-3 text-theme-sm font-medium text-gray-700 shadow-theme-xs hover:bg-gray-50 hover:text-gray-800 dark:border-gray-700 dark:bg-gray-800 dark:text-gray-400 dark:hover:bg-white/[0.03] dark:hover:text-gray-200"
        >
            View All Notification
        </a>
    </div>
</div>
