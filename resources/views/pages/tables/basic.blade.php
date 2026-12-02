@php
    $rows = [
        ['name' => 'Lindsey Curtis', 'role' => 'Web Designer', 'project' => 'Agency Website', 'budget' => '$3.9K', 'status' => 'Active', 'color' => 'success'],
        ['name' => 'Kaiya George', 'role' => 'Project Manager', 'project' => 'Technology', 'budget' => '$24.9K', 'status' => 'Pending', 'color' => 'warning'],
        ['name' => 'Zain Geidt', 'role' => 'Content Writing', 'project' => 'Blog Writing', 'budget' => '$12.7K', 'status' => 'Active', 'color' => 'success'],
        ['name' => 'Abram Schleifer', 'role' => 'Digital Marketer', 'project' => 'Social Media', 'budget' => '$2.8K', 'status' => 'Cancel', 'color' => 'error'],
    ];
@endphp

<x-layouts.admin title="Basic Tables">
    <x-shared.page-breadcrumb pageTitle="Basic Tables" />

    <x-shared.component-card title="Team Projects Table" desc="Pure Blade semantic table with zero client JS">
        <div class="overflow-x-auto rounded-xl border border-gray-200 dark:border-gray-800">
            <table class="min-w-full divide-y divide-gray-200 text-left text-sm dark:divide-gray-800">
                <thead class="bg-gray-50 text-xs font-semibold uppercase tracking-wider text-gray-500 dark:bg-gray-900/50 dark:text-gray-400">
                    <tr>
                        <th class="px-4 py-3">User</th>
                        <th class="px-4 py-3">Project Name</th>
                        <th class="px-4 py-3">Status</th>
                        <th class="px-4 py-3 text-right">Budget</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100 bg-white dark:divide-gray-800 dark:bg-gray-900">
                    @foreach($rows as $row)
                        <tr class="hover:bg-gray-50/70 dark:hover:bg-white/[0.02]">
                            <td class="px-4 py-3.5">
                                <p class="font-medium text-gray-900 dark:text-white">{{ $row['name'] }}</p>
                                <p class="text-xs text-gray-500 dark:text-gray-400">{{ $row['role'] }}</p>
                            </td>
                            <td class="px-4 py-3.5 text-gray-600 dark:text-gray-300">{{ $row['project'] }}</td>
                            <td class="px-4 py-3.5">
                                <x-base.badge :color="$row['color']">{{ $row['status'] }}</x-base.badge>
                            </td>
                            <td class="px-4 py-3.5 text-right font-medium text-gray-800 dark:text-white/90">{{ $row['budget'] }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </x-shared.component-card>
</x-layouts.admin>
