@php
    $lineOptions = [
        'chart' => ['type' => 'area', 'height' => 310, 'toolbar' => ['show' => false]],
        'colors' => ['#465FFF', '#9CB9FF'],
        'fill' => ['type' => 'gradient', 'gradient' => ['opacityFrom' => 0.55, 'opacityTo' => 0]],
        'stroke' => ['curve' => 'straight', 'width' => [2, 2]],
        'markers' => ['size' => 0],
        'grid' => [
            'xaxis' => ['lines' => ['show' => false]],
            'yaxis' => ['lines' => ['show' => true]],
        ],
        'dataLabels' => ['enabled' => false],
        'legend' => ['show' => false],
        'series' => [
            ['name' => 'Sales', 'data' => [180, 190, 170, 160, 175, 165, 170, 205, 230, 210, 240, 235]],
            ['name' => 'Revenue', 'data' => [40, 30, 50, 40, 55, 40, 70, 100, 110, 120, 150, 140]],
        ],
        'xaxis' => [
            'type' => 'category',
            'categories' => ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'],
            'axisBorder' => ['show' => false],
            'axisTicks' => ['show' => false],
            'tooltip' => ['enabled' => false],
        ],
    ];
@endphp

<x-layouts.admin title="Line Chart">
    <x-shared.page-breadcrumb pageTitle="Line Chart" />

    <div class="space-y-5 sm:space-y-6">
        <x-shared.component-card title="Line Chart 1">
            <div class="custom-scrollbar max-w-full overflow-x-auto">
                <div id="chartThree" class="-ml-4 min-w-[1000px] pl-2 xl:min-w-full">
                    <div x-data="apexChart(@js($lineOptions))" class="min-h-[310px]">
                        <div x-ref="canvas"></div>
                    </div>
                </div>
            </div>
        </x-shared.component-card>
    </div>
</x-layouts.admin>
