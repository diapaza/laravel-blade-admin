@php
    $barOptions = [
        'chart' => ['type' => 'bar', 'height' => 180, 'toolbar' => ['show' => false]],
        'colors' => ['#465fff'],
        'plotOptions' => ['bar' => ['horizontal' => false, 'columnWidth' => '39%', 'borderRadius' => 5, 'borderRadiusApplication' => 'end']],
        'dataLabels' => ['enabled' => false],
        'stroke' => ['show' => true, 'width' => 4, 'colors' => ['transparent']],
        'series' => [
            ['name' => 'Sales', 'data' => [168, 385, 201, 298, 187, 195, 291, 110, 215, 390, 280, 112]],
        ],
        'xaxis' => [
            'categories' => ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'],
            'axisBorder' => ['show' => false],
            'axisTicks' => ['show' => false],
        ],
        'legend' => ['show' => false],
        'grid' => ['yaxis' => ['lines' => ['show' => true]]],
    ];
@endphp

<x-layouts.admin title="Bar Chart">
    <x-shared.page-breadcrumb pageTitle="Bar Chart" />

    <div class="space-y-5 sm:space-y-6">
        <x-shared.component-card title="Bar Chart 1">
            <div class="custom-scrollbar max-w-full overflow-x-auto">
                <div id="chartOne" class="-ml-5 min-w-[650px] pl-2 xl:min-w-full">
                    <div x-data="apexChart(@js($barOptions))" class="min-h-[180px]">
                        <div x-ref="canvas"></div>
                    </div>
                </div>
            </div>
        </x-shared.component-card>
    </div>
</x-layouts.admin>
