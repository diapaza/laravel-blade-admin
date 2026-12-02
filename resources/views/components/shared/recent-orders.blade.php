@props([
    'title' => 'Recent Orders',
    'initialLimit' => 5,
])

@php
    $products = [
        ['name' => 'Macbook pro 13"', 'variants' => 2, 'image' => '/images/product/product-01.jpg', 'category' => 'Laptop', 'price' => '$2399.00', 'status' => 'Delivered'],
        ['name' => 'Apple Watch Ultra', 'variants' => 1, 'image' => '/images/product/product-02.jpg', 'category' => 'Watch', 'price' => '$879.00', 'status' => 'Pending'],
        ['name' => 'iPhone 15 Pro Max', 'variants' => 2, 'image' => '/images/product/product-03.jpg', 'category' => 'SmartPhone', 'price' => '$1869.00', 'status' => 'Delivered'],
        ['name' => 'iPad Pro 3rd Gen', 'variants' => 2, 'image' => '/images/product/product-04.jpg', 'category' => 'Electronics', 'price' => '$1699.00', 'status' => 'Canceled'],
        ['name' => 'Airpods Pro 2nd Gen', 'variants' => 1, 'image' => '/images/product/product-05.jpg', 'category' => 'Accessories', 'price' => '$240.00', 'status' => 'Delivered'],
        ['name' => 'Macbook Air M3 15"', 'variants' => 3, 'image' => '/images/product/product-01.jpg', 'category' => 'Laptop', 'price' => '$1499.00', 'status' => 'Pending'],
        ['name' => 'Apple Watch Series 9', 'variants' => 2, 'image' => '/images/product/product-02.jpg', 'category' => 'Watch', 'price' => '$429.00', 'status' => 'Delivered'],
        ['name' => 'iPhone 15 Plus', 'variants' => 4, 'image' => '/images/product/product-03.jpg', 'category' => 'SmartPhone', 'price' => '$899.00', 'status' => 'Canceled'],
    ];
    $categories = collect($products)->pluck('category')->unique()->values();
    $statuses = ['Delivered', 'Pending', 'Canceled'];
@endphp

<div
    x-data="{
        showFilters: false,
        showAll: false,
        search: '',
        category: 'all',
        status: 'all',
        products: @js($products),
        limit: {{ (int) $initialLimit }},
        get activeFilters() {
            let count = 0;
            if (this.search.trim()) count++;
            if (this.category !== 'all') count++;
            if (this.status !== 'all') count++;
            return count;
        },
        get filtered() {
            const q = this.search.trim().toLowerCase();
            return this.products.filter((p) => {
                const matchQ = !q || p.name.toLowerCase().includes(q) || p.category.toLowerCase().includes(q);
                const matchC = this.category === 'all' || p.category === this.category;
                const matchS = this.status === 'all' || p.status === this.status;
                return matchQ && matchC && matchS;
            });
        },
        get displayed() {
            return this.showAll || this.activeFilters > 0 ? this.filtered : this.filtered.slice(0, this.limit);
        },
        resetFilters() {
            this.search = '';
            this.category = 'all';
            this.status = 'all';
        },
        handleSeeAll() {
            if (this.activeFilters > 0) {
                this.resetFilters();
                this.showAll = true;
                return;
            }
            this.showAll = !this.showAll;
        },
    }"
    class="rounded-2xl border border-gray-200 bg-white shadow-theme-sm dark:border-gray-800 dark:bg-white/[0.03]"
>
    <div class="border-b border-gray-100 px-6 py-5 dark:border-gray-800">
        <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
            <h3 class="text-base font-medium text-gray-800 dark:text-white/90">{{ $title }}</h3>

            <div class="flex items-center gap-3">
                <button
                    type="button"
                    @click="showFilters = !showFilters"
                    class="inline-flex items-center justify-center gap-2 rounded-lg px-4 py-2 text-sm font-medium transition"
                    :class="showFilters || activeFilters > 0 ? 'bg-brand-500 text-white hover:bg-brand-600' : 'border border-gray-300 bg-white text-gray-700 hover:bg-gray-50 dark:border-gray-700 dark:bg-gray-800 dark:text-gray-300'"
                >
                    <x-lucide-sliders-horizontal class="h-4 w-4" />
                    Filter
                    <span
                        x-show="activeFilters > 0"
                        x-cloak
                        class="ml-1 inline-flex h-5 min-w-5 items-center justify-center rounded-full bg-white/20 px-1.5 text-xs font-semibold"
                        x-text="activeFilters"
                    ></span>
                </button>

                <x-base.button variant="outline" size="sm" @click="handleSeeAll()">
                    <span x-text="showAll && activeFilters === 0 ? 'Show less' : 'See all ({{ count($products) }})'">See all ({{ count($products) }})</span>
                </x-base.button>
            </div>
        </div>
    </div>

    <div class="p-4 sm:p-6">
        <div
            x-show="showFilters"
            x-cloak
            x-transition
            class="mb-4 grid grid-cols-1 gap-4 rounded-xl border border-gray-200 bg-gray-50 p-4 dark:border-gray-800 dark:bg-white/[0.02] sm:grid-cols-2 lg:grid-cols-4"
        >
            <div>
                <x-base.label label-for="recent-orders-search">Search</x-base.label>
                <x-base.input id="recent-orders-search" x-model="search" type="text" placeholder="Product or category..." />
            </div>

            <div>
                <x-base.label label-for="recent-orders-category">Category</x-base.label>
                <x-base.select id="recent-orders-category" x-model="category">
                    <option value="all">All categories</option>
                    @foreach ($categories as $category)
                        <option value="{{ $category }}">{{ $category }}</option>
                    @endforeach
                </x-base.select>
            </div>

            <div>
                <x-base.label label-for="recent-orders-status">Status</x-base.label>
                <x-base.select id="recent-orders-status" x-model="status">
                    <option value="all">All statuses</option>
                    @foreach ($statuses as $status)
                        <option value="{{ $status }}">{{ $status }}</option>
                    @endforeach
                </x-base.select>
            </div>

            <div class="flex items-end">
                <x-base.button
                    variant="outline"
                    size="sm"
                    class="h-11 w-full"
                    ::disabled="activeFilters === 0"
                    @click="resetFilters()"
                >
                    Clear filters
                </x-base.button>
            </div>
        </div>

        <div class="overflow-hidden rounded-xl border border-gray-200 bg-white dark:border-gray-800 dark:bg-white/[0.03]">
            <div class="custom-scrollbar max-w-full overflow-x-auto">
                <table class="min-w-full">
                <thead>
                    <tr class="border-b border-gray-200 dark:border-gray-700">
                        <th class="px-5 py-3 text-left sm:px-6"><p class="text-theme-xs font-medium text-gray-500 dark:text-gray-400">Products</p></th>
                        <th class="px-5 py-3 text-left sm:px-6"><p class="text-theme-xs font-medium text-gray-500 dark:text-gray-400">Category</p></th>
                        <th class="px-5 py-3 text-left sm:px-6"><p class="text-theme-xs font-medium text-gray-500 dark:text-gray-400">Price</p></th>
                        <th class="px-5 py-3 text-left sm:px-6"><p class="text-theme-xs font-medium text-gray-500 dark:text-gray-400">Status</p></th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                    <template x-for="(product, index) in displayed" :key="index">
                        <tr class="border-t border-gray-100 hover:bg-gray-50 dark:border-gray-800 dark:hover:bg-white/[0.02]">
                            <td class="px-5 py-4 sm:px-6">
                                <div class="flex items-center gap-3">
                                    <div class="h-[50px] w-[50px] shrink-0 overflow-hidden rounded-md">
                                        <img :src="product.image" :alt="product.name" class="h-full w-full object-cover" />
                                    </div>
                                    <div>
                                        <p class="text-theme-sm font-medium text-gray-800 dark:text-white/90" x-text="product.name"></p>
                                        <span class="text-theme-xs text-gray-500 dark:text-gray-400">
                                            <span x-text="product.variants"></span> Variants
                                        </span>
                                    </div>
                                </div>
                            </td>
                            <td class="px-5 py-4 text-gray-500 text-theme-sm dark:text-gray-400 sm:px-6" x-text="product.category"></td>
                            <td class="px-5 py-4 text-gray-500 text-theme-sm dark:text-gray-400 sm:px-6" x-text="product.price"></td>
                            <td class="px-5 py-4 sm:px-6">
                                <span
                                    class="rounded-full px-2 py-0.5 text-theme-xs font-medium"
                                    :class="{
                                        'bg-success-50 text-success-700 dark:bg-success-500/15 dark:text-success-500': product.status === 'Delivered',
                                        'bg-warning-50 text-warning-700 dark:bg-warning-500/15 dark:text-warning-400': product.status === 'Pending',
                                        'bg-error-50 text-error-700 dark:bg-error-500/15 dark:text-error-500': product.status === 'Canceled',
                                    }"
                                    x-text="product.status"
                                ></span>
                            </td>
                        </tr>
                    </template>
                    <tr x-show="displayed.length === 0">
                        <td colspan="4" class="px-5 py-8 text-center text-theme-sm text-gray-400 dark:text-gray-500">No results found.</td>
                    </tr>
                </tbody>
            </table>
            </div>
        </div>
    </div>
</div>
