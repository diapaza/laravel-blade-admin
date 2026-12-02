@php
    $basicItems = [
        ['label' => 'Apps', 'value' => 24, 'color' => '#465fff'],
        ['label' => 'Messages', 'value' => 16, 'color' => '#12b76a'],
        ['label' => 'Media', 'value' => 22, 'color' => '#f79009'],
        ['label' => 'System', 'value' => 12, 'color' => '#7a5af8'],
    ];

    $iconItems = [
        ['label' => 'Apps', 'value' => 24, 'color' => '#465fff', 'icon' => 'layout-grid'],
        ['label' => 'Messages', 'value' => 16, 'color' => '#12b76a', 'icon' => 'mail'],
        ['label' => 'Documents', 'value' => 22, 'color' => '#f79009', 'icon' => 'file-text'],
        ['label' => 'Analytics', 'value' => 12, 'color' => '#0ba5ec', 'icon' => 'pie-chart'],
    ];

    $customItems = [
        ['label' => 'Database', 'value' => 64, 'color' => '#465fff'],
        ['label' => 'Backups', 'value' => 48, 'color' => '#0ba5ec'],
        ['label' => 'Logs', 'value' => 28, 'color' => '#fd853a'],
    ];
@endphp

<x-layouts.admin title="MeterGroup">
    <x-shared.page-breadcrumb pageTitle="MeterGroup" />

    <div class="space-y-6">
        <div class="grid grid-cols-1 gap-6 lg:grid-cols-2">
            <x-shared.component-card title="Basic MeterGroup">
                <x-base.meter-group :items="$basicItems" />
            </x-shared.component-card>

            <x-shared.component-card title="With Icons & Label Start">
                <div class="space-y-3">
                    <div class="flex flex-wrap items-center gap-x-5 gap-y-2 text-xs">
                        @foreach ($iconItems as $item)
                            <div class="flex items-center gap-2">
                                <x-dynamic-component :component="'lucide-' . $item['icon']" class="h-3.5 w-3.5" style="color: {{ $item['color'] }}" />
                                <span class="text-gray-600 dark:text-gray-400">{{ $item['label'] }}</span>
                                <span class="font-semibold text-gray-900 dark:text-white">({{ $item['value'] }}%)</span>
                            </div>
                        @endforeach
                    </div>
                    <div class="flex h-4 w-full overflow-hidden rounded-full bg-gray-100 dark:bg-gray-800">
                        @foreach ($iconItems as $item)
                            <div class="h-full first:rounded-l-full last:rounded-r-full" style="width: {{ $item['value'] }}%; background-color: {{ $item['color'] }}"></div>
                        @endforeach
                    </div>
                </div>
            </x-shared.component-card>

            <x-shared.component-card title="Vertical Orientation">
                <div class="flex items-center justify-center gap-6 py-2">
                    <div class="flex h-40 w-4 flex-col-reverse overflow-hidden rounded-full bg-gray-100 dark:bg-gray-800">
                        @foreach ($basicItems as $item)
                            <div style="height: {{ $item['value'] }}%; background-color: {{ $item['color'] }}"></div>
                        @endforeach
                    </div>
                    <div class="space-y-2.5 text-xs">
                        @foreach ($basicItems as $item)
                            <div class="flex items-center gap-2">
                                <span class="h-2.5 w-2.5 rounded-full" style="background-color: {{ $item['color'] }}"></span>
                                <span class="text-gray-600 dark:text-gray-400">{{ $item['label'] }}</span>
                                <span class="font-semibold text-gray-900 dark:text-white">({{ $item['value'] }}%)</span>
                            </div>
                        @endforeach
                    </div>
                </div>
            </x-shared.component-card>

            <x-shared.component-card title="Custom Range (Max 200 GB)">
                <div class="space-y-3">
                    <div class="flex items-center justify-between text-theme-sm">
                        <span class="font-medium text-gray-700 dark:text-gray-300">Server Disk Allocation</span>
                        <span class="font-semibold text-brand-500">70% used</span>
                    </div>
                    <div class="flex h-3 w-full overflow-hidden rounded-full bg-gray-100 dark:bg-gray-800">
                        @foreach ($customItems as $item)
                            <div class="h-full first:rounded-l-full last:rounded-r-full" style="width: {{ $item['value'] / 200 * 100 }}%; background-color: {{ $item['color'] }}"></div>
                        @endforeach
                    </div>
                    <div class="flex flex-wrap items-center gap-x-5 gap-y-2 text-xs">
                        @foreach ($customItems as $item)
                            <div class="flex items-center gap-2">
                                <span class="h-2.5 w-2.5 rounded-full" style="background-color: {{ $item['color'] }}"></span>
                                <span class="text-gray-600 dark:text-gray-400">{{ $item['label'] }}</span>
                                <span class="font-semibold text-gray-900 dark:text-white">({{ $item['value'] / 2 }}%)</span>
                            </div>
                        @endforeach
                    </div>
                </div>
            </x-shared.component-card>
        </div>

        <x-shared.component-card title="Cloud Storage Breakdown" desc="Shared component composing BaseCard + BaseMeterGroup">
            <x-slot:header>
                <x-base.button size="sm" variant="outline">Manage Storage</x-base.button>
            </x-slot:header>

            <div class="space-y-4">
                <div class="flex items-center justify-between">
                    <span class="text-sm text-gray-500 dark:text-gray-400">Used space</span>
                    <span class="text-sm text-gray-800 dark:text-white/90"><strong>74 GB</strong> / 100 GB</span>
                </div>
                <div class="flex h-4 w-full overflow-hidden rounded-full bg-gray-100 dark:bg-gray-800">
                    @foreach ($iconItems as $item)
                        <div class="h-full first:rounded-l-full last:rounded-r-full" style="width: {{ $item['value'] }}%; background-color: {{ $item['color'] }}"></div>
                    @endforeach
                </div>

                <div class="grid grid-cols-2 gap-3 lg:grid-cols-4">
                    @foreach ($iconItems as $item)
                        <div class="rounded-xl border border-gray-200 p-4 dark:border-gray-800">
                            <div class="flex items-center gap-2 text-xs text-gray-500 dark:text-gray-400">
                                <x-dynamic-component :component="'lucide-' . $item['icon']" class="h-4 w-4" style="color: {{ $item['color'] }}" />
                                {{ $item['label'] }}
                            </div>
                            <p class="mt-2 text-sm font-semibold text-gray-800 dark:text-white/90">{{ $item['value'] }}%</p>
                        </div>
                    @endforeach
                </div>
            </div>
        </x-shared.component-card>
    </div>
</x-layouts.admin>
