@php
    $rows = \App\Data\UserData::teamMembers();
@endphp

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
                                        <x-base.status-badge :status="$row['status']" />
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