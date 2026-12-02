<x-layouts.admin title="User Profile">
    <x-shared.page-breadcrumb pageTitle="User Profile" />

    <div class="space-y-6" x-data="{ editOpen: false }">
        <x-base.card>
            <div class="flex flex-col items-start justify-between gap-4 sm:flex-row sm:items-center">
                <div class="flex items-center gap-4">
                    <x-base.avatar src="/images/user/owner.jpg" alt="Musharof Chowdhury" size="xl" status="online" />
                    <div>
                        <h3 class="text-lg font-semibold text-gray-900 dark:text-white">Musharof Chowdhury</h3>
                        <p class="text-sm text-gray-500 dark:text-gray-400">Team Manager · Arizona, United States</p>
                    </div>
                </div>
                <x-base.button variant="outline" size="sm" @click="editOpen = true">
                    <x-lucide-pencil class="h-4 w-4" />
                    Edit Profile
                </x-base.button>
            </div>
        </x-base.card>

        <x-shared.component-card title="Personal Information" desc="Account owner contact and role details">
            <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
                <div>
                    <p class="text-xs text-gray-500 dark:text-gray-400">First Name</p>
                    <p class="mt-1 text-sm font-medium text-gray-800 dark:text-white/90">Musharof</p>
                </div>
                <div>
                    <p class="text-xs text-gray-500 dark:text-gray-400">Last Name</p>
                    <p class="mt-1 text-sm font-medium text-gray-800 dark:text-white/90">Chowdhury</p>
                </div>
                <div>
                    <p class="text-xs text-gray-500 dark:text-gray-400">Email Address</p>
                    <p class="mt-1 text-sm font-medium text-gray-800 dark:text-white/90">randomuser@pimjo.com</p>
                </div>
                <div>
                    <p class="text-xs text-gray-500 dark:text-gray-400">Phone</p>
                    <p class="mt-1 text-sm font-medium text-gray-800 dark:text-white/90">+09 363 398 46</p>
                </div>
            </div>
        </x-shared.component-card>

        <x-base.modal x-model="editOpen" title="Edit Profile">
            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                <div>
                    <x-base.label>First Name</x-base.label>
                    <x-base.input value="Musharof" />
                </div>
                <div>
                    <x-base.label>Last Name</x-base.label>
                    <x-base.input value="Chowdhury" />
                </div>
                <div class="sm:col-span-2">
                    <x-base.label>Email</x-base.label>
                    <x-base.input type="email" value="randomuser@pimjo.com" />
                </div>
            </div>
            <x-slot:footer>
                <x-base.button variant="outline" size="sm" @click="editOpen = false">Cancel</x-base.button>
                <x-base.button size="sm" @click="editOpen = false; $store.toast.success('Profile updated', 'Your profile changes have been saved.')">Save Changes</x-base.button>
            </x-slot:footer>
        </x-base.modal>
    </div>
</x-layouts.admin>
