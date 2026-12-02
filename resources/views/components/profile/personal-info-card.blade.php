<div {{ $attributes->merge(['class' => 'mb-6 rounded-2xl border border-gray-200 p-5 dark:border-gray-800 lg:p-6']) }}>
    <div class="flex flex-col gap-6 lg:flex-row lg:items-start lg:justify-between">
        <div class="min-w-0 flex-1">
            <h4 class="text-lg font-semibold text-gray-800 dark:text-white/90 lg:mb-6">Personal Information</h4>
            <div class="grid grid-cols-1 gap-4 lg:grid-cols-2 lg:gap-7 2xl:gap-x-32">
                <div>
                    <p class="mb-2 text-xs leading-normal text-gray-500 dark:text-gray-400">First Name</p>
                    <p class="text-sm font-medium text-gray-800 dark:text-white/90" x-text="profile.firstName"></p>
                </div>
                <div>
                    <p class="mb-2 text-xs leading-normal text-gray-500 dark:text-gray-400">Last Name</p>
                    <p class="text-sm font-medium text-gray-800 dark:text-white/90" x-text="profile.lastName"></p>
                </div>
                <div>
                    <p class="mb-2 text-xs leading-normal text-gray-500 dark:text-gray-400">Email address</p>
                    <p class="text-sm font-medium text-gray-800 dark:text-white/90" x-text="profile.email"></p>
                </div>
                <div>
                    <p class="mb-2 text-xs leading-normal text-gray-500 dark:text-gray-400">Phone</p>
                    <p class="text-sm font-medium text-gray-800 dark:text-white/90" x-text="profile.phone"></p>
                </div>
                <div>
                    <p class="mb-2 text-xs leading-normal text-gray-500 dark:text-gray-400">Bio</p>
                    <p class="text-sm font-medium text-gray-800 dark:text-white/90" x-text="profile.bio"></p>
                </div>
            </div>
        </div>

        <x-base.button variant="outline" size="sm" class="shrink-0 rounded-full" @click="personalOpen = true">
            <x-lucide-pencil class="h-4 w-4" /> Edit
        </x-base.button>
    </div>
</div>
