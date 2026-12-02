@php
    $rows = [
        ['name' => 'Lindsey Curtis', 'role' => 'Web Designer', 'avatar' => '/images/user/user-17.jpg', 'project' => 'Agency Website', 'team' => ['/images/user/user-22.jpg', '/images/user/user-23.jpg', '/images/user/user-24.jpg'], 'status' => 'Active', 'budget' => '3.9K'],
        ['name' => 'Kaiya George', 'role' => 'Project Manager', 'avatar' => '/images/user/user-18.jpg', 'project' => 'Technology', 'team' => ['/images/user/user-25.jpg', '/images/user/user-26.jpg'], 'status' => 'Pending', 'budget' => '24.9K'],
        ['name' => 'Zain Geidt', 'role' => 'Content Writer', 'avatar' => '/images/user/user-19.jpg', 'project' => 'Blog Writing', 'team' => ['/images/user/user-27.jpg'], 'status' => 'Active', 'budget' => '12.7K'],
        ['name' => 'Abram Schleifer', 'role' => 'Digital Marketer', 'avatar' => '/images/user/user-20.jpg', 'project' => 'Social Media', 'team' => ['/images/user/user-28.jpg', '/images/user/user-29.jpg', '/images/user/user-30.jpg'], 'status' => 'Cancel', 'budget' => '2.8K'],
        ['name' => 'Carla George', 'role' => 'Front-end Developer', 'avatar' => '/images/user/user-21.jpg', 'project' => 'Website', 'team' => ['/images/user/user-31.jpg', '/images/user/user-32.jpg', '/images/user/user-33.jpg'], 'status' => 'Active', 'budget' => '4.5K'],
    ];

    $statusClasses = [
        'Active' => 'bg-success-50 text-success-700 dark:bg-success-500/15 dark:text-success-500',
        'Pending' => 'bg-warning-50 text-warning-700 dark:bg-warning-500/15 dark:text-warning-400',
        'Cancel' => 'bg-error-50 text-error-700 dark:bg-error-500/15 dark:text-error-500',
    ];
@endphp

<x-layouts.admin title="Basic Tables">
    <x-shared.page-breadcrumb pageTitle="Basic Tables" />

    <div class="space-y-5 sm:space-y-6">
        <x-shared.component-card title="Basic Table 1">
            <div class="overflow-hidden rounded-xl border border-gray-200 bg-white dark:border-gray-800 dark:bg-white/[0.03]">
                <div class="custom-scrollbar max-w-full overflow-x-auto">
                    <table class="min-w-full">
                        <thead>
                            <tr class="border-b border-gray-200 dark:border-gray-700">
                                <th class="w-3/11 px-5 py-3 text-left sm:px-6"><p class="text-theme-xs font-medium text-gray-500 dark:text-gray-400">User</p></th>
                                <th class="w-2/11 px-5 py-3 text-left sm:px-6"><p class="text-theme-xs font-medium text-gray-500 dark:text-gray-400">Project Name</p></th>
                                <th class="w-2/11 px-5 py-3 text-left sm:px-6"><p class="text-theme-xs font-medium text-gray-500 dark:text-gray-400">Team</p></th>
                                <th class="w-2/11 px-5 py-3 text-left sm:px-6"><p class="text-theme-xs font-medium text-gray-500 dark:text-gray-400">Status</p></th>
                                <th class="w-2/11 px-5 py-3 text-left sm:px-6"><p class="text-theme-xs font-medium text-gray-500 dark:text-gray-400">Budget</p></th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                            @foreach ($rows as $row)
                                <tr class="border-t border-gray-100 dark:border-gray-800">
                                    <td class="px-5 py-4 sm:px-6">
                                        <div class="flex items-center gap-3">
                                            <div class="h-10 w-10 overflow-hidden rounded-full">
                                                <img src="{{ $row['avatar'] }}" alt="{{ $row['name'] }}" />
                                            </div>
                                            <div>
                                                <span class="block text-theme-sm font-medium text-gray-800 dark:text-white/90">{{ $row['name'] }}</span>
                                                <span class="block text-theme-xs text-gray-500 dark:text-gray-400">{{ $row['role'] }}</span>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-5 py-4 sm:px-6">
                                        <p class="text-theme-sm text-gray-500 dark:text-gray-400">{{ $row['project'] }}</p>
                                    </td>
                                    <td class="px-5 py-4 sm:px-6">
                                        <div class="flex -space-x-2">
                                            @foreach ($row['team'] as $member)
                                                <div class="h-6 w-6 overflow-hidden rounded-full border-2 border-white dark:border-gray-900">
                                                    <img src="{{ $member }}" alt="team member" />
                                                </div>
                                            @endforeach
                                        </div>
                                    </td>
                                    <td class="px-5 py-4 sm:px-6">
                                        <span class="rounded-full px-2 py-0.5 text-theme-xs font-medium {{ $statusClasses[$row['status']] }}">
                                            {{ $row['status'] }}
                                        </span>
                                    </td>
                                    <td class="px-5 py-4 sm:px-6">
                                        <p class="text-theme-sm text-gray-500 dark:text-gray-400">{{ $row['budget'] }}</p>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </x-shared.component-card>
    </div>
</x-layouts.admin>
