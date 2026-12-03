@php
    $products = \App\Data\ProductData::forPickList();
@endphp

<div class="space-y-6">
    <x-shared.component-card title="Basic">
        <x-shared.pick-list
            :source="array_slice($products, 0, 5)"
            :target="array_slice($products, 5)"
            source-header="Available Products"
            target-header="Selected Products"
        />
    </x-shared.component-card>

    <x-shared.component-card title="Checkbox & Drag-and-Drop">
        <x-shared.pick-list
            :source="array_slice($products, 0, 6)"
            :target="array_slice($products, 6)"
            source-header="Catalog"
            target-header="Featured"
            :show-checkboxes="true"
        />
    </x-shared.component-card>

    <x-shared.component-card title="Filter (filterBy: name, category)">
        <x-shared.pick-list
            :source="array_slice($products, 0, 5)"
            :target="array_slice($products, 5)"
            source-header="All Items"
            target-header="Shortlist"
            :filterable="true"
        />
    </x-shared.component-card>

    <x-shared.component-card title="Role Permissions PickList" desc="Dual-list selector for assigning permissions">
        <x-demos.picklist.role-permissions-picklist />
    </x-shared.component-card>
</div>
