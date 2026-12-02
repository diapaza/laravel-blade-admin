@php
    $storageItems = [
        ['label' => 'Aplicaciones', 'value' => 28, 'unit' => ' GB', 'color' => '#465fff'],
        ['label' => 'Multimedia', 'value' => 22, 'unit' => ' GB', 'color' => '#12b76a'],
        ['label' => 'Documentos', 'value' => 16, 'unit' => ' GB', 'color' => '#f79009'],
        ['label' => 'Sistema', 'value' => 14, 'unit' => ' GB', 'color' => '#0ba5ec'],
    ];

    $teamCapacity = [
        ['label' => 'Backend', 'value' => 35, 'color' => '#465fff'],
        ['label' => 'Frontend', 'value' => 25, 'color' => '#7a5af8'],
        ['label' => 'QA & DevOps', 'value' => 20, 'color' => '#12b76a'],
        ['label' => 'Libre', 'value' => 20, 'color' => '#d0d5dd'],
    ];
@endphp

<x-layouts.admin title="MeterGroup">
    <x-shared.page-breadcrumb pageTitle="MeterGroup" />

    <div class="space-y-6">
        <x-shared.component-card title="Storage Distribution Card" desc="Uso de almacenamiento por categoría (80 GB usados de 100 GB)">
            <div class="mb-5 grid grid-cols-2 gap-4 sm:grid-cols-4">
                @foreach ($storageItems as $item)
                    <div class="rounded-xl border border-gray-200 p-4 dark:border-gray-800">
                        <div class="flex items-center justify-between">
                            <span class="text-xs font-medium text-gray-500 dark:text-gray-400">{{ $item['label'] }}</span>
                            <span class="h-2.5 w-2.5 rounded-full" style="background-color: {{ $item['color'] }};"></span>
                        </div>
                        <p class="mt-2 text-lg font-bold text-gray-900 dark:text-white">{{ $item['value'] }}{{ $item['unit'] }}</p>
                    </div>
                @endforeach
            </div>
            <x-base.meter-group :items="$storageItems" :max="100" size="lg" />
        </x-shared.component-card>

        <x-shared.component-card title="Team Allocation & Sizes" desc="Variantes compacta (sm) y estándar (md)">
            <div class="space-y-6">
                <x-base.meter-group :items="$teamCapacity" :max="100" size="sm" />
                <x-base.divider />
                <x-base.meter-group :items="$teamCapacity" :max="100" size="md" />
            </div>
        </x-shared.component-card>
    </div>
</x-layouts.admin>
