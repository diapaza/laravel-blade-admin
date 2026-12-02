@php
    $basicItems = [
        ['label' => 'View Details', 'icon' => 'eye', 'shortcut' => '⌘O'],
        ['label' => 'Rename', 'icon' => 'pencil', 'shortcut' => 'F2'],
        ['label' => 'Reload', 'icon' => 'refresh-cw', 'shortcut' => '⌘R'],
        ['label' => 'Disabled Action', 'icon' => 'settings'],
        ['divider' => true],
        ['label' => 'Delete', 'icon' => 'trash-2', 'shortcut' => 'Del', 'danger' => true],
    ];

    $submenuItems = [
        ['label' => 'Share', 'icon' => 'send'],
        ['label' => 'Email', 'icon' => 'mail'],
        ['label' => 'Copy Link', 'icon' => 'paperclip', 'shortcut' => '⌘L'],
        ['label' => 'Team Workspace', 'icon' => 'users'],
        ['divider' => true],
        ['label' => 'Export · PDF', 'icon' => 'file-text'],
        ['label' => 'Export · CSV', 'icon' => 'file-text'],
        ['label' => 'View · Compact', 'icon' => 'eye'],
        ['divider' => true],
        ['label' => 'Archive', 'icon' => 'archive'],
        ['label' => 'Delete', 'icon' => 'trash-2', 'danger' => true],
    ];

    $files = [
        ['name' => 'Q4-Financial-Report.pdf', 'kind' => 'file', 'size' => '2.4 MB', 'updated' => '2 hours ago', 'tag' => 'Finance', 'color' => 'primary'],
        ['name' => 'Design-System-Assets', 'kind' => 'folder', 'size' => '148 MB', 'updated' => 'Yesterday', 'tag' => 'Design', 'color' => 'info'],
        ['name' => 'Release-Notes-v2.4.md', 'kind' => 'file', 'size' => '42 KB', 'updated' => '3 days ago', 'tag' => 'Approved', 'color' => 'success'],
        ['name' => 'Pending-Invoices-2026', 'kind' => 'folder', 'size' => '18.6 MB', 'updated' => 'Last week', 'tag' => 'Review', 'color' => 'warning'],
    ];

    $fileActions = ['View Details', 'Rename', 'Share', 'Archive', 'Delete'];
@endphp

<x-layouts.admin title="ContextMenu">
    <x-shared.page-breadcrumb pageTitle="Context Menu" />

    <div class="space-y-6">
        <div class="grid grid-cols-1 gap-6 lg:grid-cols-2">
            <x-shared.component-card title="Basic">
                <x-base.context-menu :items="$basicItems">
                    <div class="flex h-44 cursor-context-menu flex-col items-center justify-center rounded-xl border border-dashed border-gray-300 bg-gray-50/80 p-6 text-center transition-colors hover:border-brand-400 dark:border-gray-700 dark:bg-white/[0.02] dark:hover:border-brand-500">
                        <p class="text-sm font-medium text-gray-800 dark:text-white/90">Right-click anywhere in this area</p>
                        <p class="mt-1 text-theme-xs text-gray-500 dark:text-gray-400">
                            Opens a basic context menu with icons, shortcuts, and destructive action
                        </p>
                    </div>
                </x-base.context-menu>
            </x-shared.component-card>

            <x-shared.component-card title="Submenus">
                <x-base.context-menu :items="$submenuItems">
                    <div class="flex h-44 cursor-context-menu flex-col items-center justify-center rounded-xl border border-dashed border-gray-300 bg-gray-50/80 p-6 text-center transition-colors hover:border-brand-400 dark:border-gray-700 dark:bg-white/[0.02] dark:hover:border-brand-500">
                        <p class="text-sm font-medium text-gray-800 dark:text-white/90">Right-click to open nested submenus</p>
                        <p class="mt-1 text-theme-xs text-gray-500 dark:text-gray-400">
                            Hover over items with arrows (Share, Export, View) to expand nested menus
                        </p>
                    </div>
                </x-base.context-menu>
            </x-shared.component-card>
        </div>

        <x-shared.component-card title="File List with Shared ContextMenu">
            <p class="mb-4 text-sm text-gray-500 dark:text-gray-400">
                Right-click any row below to trigger actions scoped to that specific item using a single shared menu instance.
            </p>

            <div
                x-data="{
                    open: false,
                    x: 0,
                    y: 0,
                    file: null,
                    show(event, item) {
                        event.preventDefault();
                        this.file = item;
                        this.x = Math.min(event.clientX, window.innerWidth - 220);
                        this.y = Math.min(event.clientY, window.innerHeight - 220);
                        this.open = true;
                    },
                    action(label) {
                        this.open = false;
                        if (!this.file) return;
                        if (label === 'Delete') {
                            $store.toast.error(label + ': ' + this.file.name);
                            return;
                        }
                        $store.toast.success(label + ': ' + this.file.name);
                    },
                }"
                @click.window="open = false"
                @keydown.escape.window="open = false"
            >
                <div class="divide-y divide-gray-100 overflow-hidden rounded-xl border border-gray-200 dark:divide-gray-800 dark:border-gray-800">
                    @foreach ($files as $file)
                        <div
                            @contextmenu="show($event, @js($file))"
                            class="flex cursor-context-menu items-center justify-between gap-3 px-4 py-3 hover:bg-gray-50 dark:hover:bg-white/[0.02]"
                        >
                            <div class="flex min-w-0 items-center gap-3">
                                <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-gray-100 text-gray-600 dark:bg-gray-800 dark:text-gray-300">
                                    @if ($file['kind'] === 'folder')
                                        <x-lucide-folder class="h-4 w-4" />
                                    @else
                                        <x-lucide-file-text class="h-4 w-4" />
                                    @endif
                                </div>
                                <div class="min-w-0">
                                    <p class="truncate text-sm font-medium text-gray-800 dark:text-white/90">{{ $file['name'] }}</p>
                                    <p class="text-xs text-gray-500 dark:text-gray-400">{{ $file['size'] }} · {{ $file['updated'] }}</p>
                                </div>
                            </div>
                            <x-base.badge :color="$file['color']" size="sm">{{ $file['tag'] }}</x-base.badge>
                        </div>
                    @endforeach
                </div>

                <template x-teleport="body">
                    <div
                        x-show="open"
                        x-cloak
                        x-transition.opacity.duration.100ms
                        :style="`left: ${x}px; top: ${y}px;`"
                        class="fixed z-999999 w-52 rounded-xl border border-gray-200 bg-white p-1.5 shadow-theme-xl dark:border-gray-800 dark:bg-gray-900"
                    >
                        @foreach ($fileActions as $action)
                            <button
                                type="button"
                                @click="action(@js($action))"
                                class="flex w-full items-center justify-between rounded-lg px-3 py-2 text-left text-xs font-medium {{ $action === 'Delete' ? 'text-error-600 hover:bg-error-50 dark:text-error-400 dark:hover:bg-error-500/10' : 'text-gray-700 hover:bg-gray-100 dark:text-gray-200 dark:hover:bg-white/5' }}"
                            >
                                {{ $action }}
                            </button>
                        @endforeach
                    </div>
                </template>
            </div>
        </x-shared.component-card>
    </div>
</x-layouts.admin>
