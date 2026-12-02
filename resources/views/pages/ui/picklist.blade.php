@php
    $products = [
        ['id' => '1', 'name' => 'Macbook pro 13"', 'category' => 'Laptop', 'price' => '$2399.00', 'image' => '/images/product/product-01.jpg'],
        ['id' => '2', 'name' => 'Apple Watch Ultra', 'category' => 'Watch', 'price' => '$879.00', 'image' => '/images/product/product-02.jpg'],
        ['id' => '3', 'name' => 'iPhone 15 Pro Max', 'category' => 'SmartPhone', 'price' => '$1869.00', 'image' => '/images/product/product-03.jpg'],
        ['id' => '4', 'name' => 'iPad Pro 3rd Gen', 'category' => 'Electronics', 'price' => '$1699.00', 'image' => '/images/product/product-04.jpg'],
        ['id' => '5', 'name' => 'Airpods Pro 2nd Gen', 'category' => 'Accessories', 'price' => '$240.00', 'image' => '/images/product/product-05.jpg'],
        ['id' => '6', 'name' => 'Macbook Air M3 15"', 'category' => 'Laptop', 'price' => '$1499.00', 'image' => '/images/product/product-01.jpg'],
        ['id' => '7', 'name' => 'Apple Watch Series 9', 'category' => 'Watch', 'price' => '$429.00', 'image' => '/images/product/product-02.jpg'],
        ['id' => '8', 'name' => 'iPhone 15 Plus', 'category' => 'SmartPhone', 'price' => '$899.00', 'image' => '/images/product/product-03.jpg'],
    ];
@endphp

<x-layouts.admin title="PickList">
    <x-shared.page-breadcrumb pageTitle="PickList" />

    <div class="space-y-6">
        <x-shared.component-card title="Basic">
            <x-base.pick-list
                :source="array_slice($products, 0, 5)"
                :target="array_slice($products, 5)"
                source-header="Available Products"
                target-header="Selected Products"
            />
        </x-shared.component-card>

        <x-shared.component-card title="Checkbox & Drag-and-Drop">
            <x-base.pick-list
                :source="array_slice($products, 0, 6)"
                :target="array_slice($products, 6)"
                source-header="Catalog"
                target-header="Featured"
                :show-checkboxes="true"
            />
        </x-shared.component-card>

        <x-shared.component-card title="Filter (filterBy: name, category)">
            <x-base.pick-list
                :source="array_slice($products, 0, 5)"
                :target="array_slice($products, 5)"
                source-header="All Items"
                target-header="Shortlist"
                :filterable="true"
            />
        </x-shared.component-card>

        <x-shared.component-card title="Role Permissions PickList" desc="Livewire dual-list selector for assigning permissions">
            <livewire:demos.pick-list-demo />
        </x-shared.component-card>
    </div>
</x-layouts.admin>
