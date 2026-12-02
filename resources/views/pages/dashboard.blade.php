<x-layouts.admin title="Ecommerce Dashboard">
    <div class="grid grid-cols-12 gap-4 md:gap-6">
        <!-- Left 7 cols: Metrics + Monthly Target -->
        <div class="col-span-12 min-w-0 space-y-6 xl:col-span-7">
            <x-ecommerce.metrics />
            <x-ecommerce.monthly-target />
        </div>

        <!-- Right 5 cols: Monthly Sales -->
        <div class="col-span-12 min-w-0 xl:col-span-5">
            <x-ecommerce.monthly-sale />
        </div>

        <!-- Statistics Chart -->
        <div class="col-span-12 min-w-0">
            <x-ecommerce.statistics-chart />
        </div>

        <!-- Recent Orders -->
        <div class="col-span-12 min-w-0">
            <x-ecommerce.recent-orders />
        </div>
    </div>
</x-layouts.admin>
