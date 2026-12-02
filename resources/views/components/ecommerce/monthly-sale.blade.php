@php
    $menuItems = [
        ['label' => 'View More'],
        ['label' => 'Delete'],
    ];

    $options = [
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
        'fill' => ['opacity' => 1],
    ];
@endphp

<div class="overflow-hidden rounded-2xl border border-gray-200 bg-white px-5 pt-5 dark:border-gray-800 dark:bg-white/[0.03] sm:px-6 sm:pt-6">
    <div class="flex items-center justify-between">
        <h3 class="text-lg font-semibold text-gray-800 dark:text-white/90">Monthly Sales</h3>
        <x-shared.dropdown-menu :items="$menuItems" />
    </div>

    <div class="custom-scrollbar max-w-full overflow-x-auto">
        <div id="chartOne" class="-ml-5 min-w-[650px] pl-2 xl:min-w-full">
            <x-base.chart :options="$options" :height="180" />
        </div>
    </div>
</div>
