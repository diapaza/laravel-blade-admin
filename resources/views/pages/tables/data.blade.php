@php $users = \App\Data\UserData::all(); @endphp

<x-layouts.admin title="Data Tables">
    <x-shared.page-breadcrumb pageTitle="Data Tables" />

    <div class="space-y-5 sm:space-y-6">
        <x-shared.component-card title="Basic Data Table">
            <x-tables.users-data-table :rows="array_slice($users, 0, 6)" />
        </x-shared.component-card>

        <x-shared.component-card title="Data Table with Filters">
            <x-tables.users-data-table :rows="$users" :searchable="true" :page-size="5" />
        </x-shared.component-card>

        <x-ecommerce.recent-orders title="Data Table with Filter Bar & See All" />
    </div>
</x-layouts.admin>
