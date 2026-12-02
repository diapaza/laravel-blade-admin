@php
    $options = [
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

<div class="rounded-2xl border border-gray-200 bg-white px-5 pb-5 pt-5 dark:border-gray-800 dark:bg-white/[0.03] sm:px-6 sm:pt-6">
    <div class="mb-6 flex flex-col gap-5 sm:flex-row sm:items-center sm:justify-between">
        <div class="w-full sm:w-auto">
            <h3 class="text-lg font-semibold text-gray-800 dark:text-white/90">Statistics</h3>
            <p class="mt-1 text-theme-sm text-gray-500 dark:text-gray-400">
                Target you've set for each month
            </p>
        </div>

        <div class="flex items-center gap-3">
            <x-base.segmented-control
                :options="[
                    ['value' => 'monthly', 'label' => 'Monthly'],
                    ['value' => 'quarterly', 'label' => 'Quarterly'],
                    ['value' => 'annually', 'label' => 'Annually'],
                ]"
            />
            <x-base.date-range-picker />
        </div>
    </div>

    <div class="custom-scrollbar max-w-full overflow-x-auto">
        <div id="chartThree" class="-ml-4 min-w-[1000px] pl-2 xl:min-w-full">
            <x-base.chart :options="$options" :height="310" />
        </div>
    </div>
</div>
