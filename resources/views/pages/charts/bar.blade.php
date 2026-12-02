@php
    $barOptions = [
        'chart' => ['type' => 'bar', 'height' => 340, 'toolbar' => ['show' => false]],
        'plotOptions' => ['bar' => ['borderRadius' => 6, 'columnWidth' => '45%']],
        'colors' => ['#465fff', '#f79009'],
        'dataLabels' => ['enabled' => false],
        'series' => [
            ['name' => 'Desktop', 'data' => [44, 55, 57, 56, 61, 58, 63, 60, 66]],
            ['name' => 'Mobile', 'data' => [35, 41, 36, 26, 45, 48, 52, 53, 41]],
        ],
        'xaxis' => ['categories' => ['Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct']],
    ];
@endphp

<x-layouts.admin title="Bar Chart">
    <x-shared.page-breadcrumb pageTitle="Bar Chart" />

    <x-shared.component-card title="Traffic by Device" desc="Lazy-loaded ApexCharts grouped bar comparison">
        <div x-data="apexChart(@js($barOptions))" class="min-h-[340px]">
            <div x-ref="canvas"></div>
        </div>
    </x-shared.component-card>
</x-layouts.admin>
