<x-layouts.admin title="User Profile">
    <x-shared.page-breadcrumb pageTitle="User Profile" />

    <div class="space-y-6" x-data="{ editOpen: false, addressOpen: false }">
        <!-- Profile Header Card -->
        <x-base.card>
            <div class="flex flex-col items-start justify-between gap-4 sm:flex-row sm:items-center">
                <div class="flex items-center gap-4">
                    <x-base.avatar src="/images/user/owner.jpg" alt="Musharof Chowdhury" size="xl" status="online" />
                    <div>
                        <h3 class="text-lg font-semibold text-gray-900 dark:text-white">Musharof Chowdhury</h3>
                        <p class="text-sm text-gray-500 dark:text-gray-400">Team Manager · Arizona, United States</p>
                    </div>
                </div>
                <div class="flex items-center gap-2">
                    <a href="#" class="flex h-9 w-9 items-center justify-center rounded-full border border-gray-200 text-gray-500 hover:bg-gray-50 dark:border-gray-800 dark:text-gray-400 dark:hover:bg-white/5" aria-label="GitHub">
                        <x-lucide-github class="h-4 w-4" />
                    </a>
                    <a href="#" class="flex h-9 w-9 items-center justify-center rounded-full border border-gray-200 text-gray-500 hover:bg-gray-50 dark:border-gray-800 dark:text-gray-400 dark:hover:bg-white/5" aria-label="LinkedIn">
                        <x-lucide-linkedin class="h-4 w-4" />
                    </a>
                    <x-base.button variant="outline" size="sm" @click="editOpen = true">
                        <x-lucide-pencil class="h-4 w-4" /> Edit
                    </x-base.button>
                </div>
            </div>
        </x-base.card>

        <!-- Personal Info -->
        <x-shared.component-card title="Personal Information" desc="Account owner contact and role details">
            <div class="grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-3">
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
                <div class="sm:col-span-2">
                    <p class="text-xs text-gray-500 dark:text-gray-400">Bio</p>
                    <p class="mt-1 text-sm font-medium text-gray-800 dark:text-white/90">Team Manager & Lead Frontend Architect</p>
                </div>
            </div>
        </x-shared.component-card>

        <!-- Address Card -->
        <x-shared.component-card title="Address" desc="Billing and headquarters location">
            <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-start">
                <div class="grid flex-1 grid-cols-1 gap-5 sm:grid-cols-2">
                    <div>
                        <p class="text-xs text-gray-500 dark:text-gray-400">Country</p>
                        <p class="mt-1 text-sm font-medium text-gray-800 dark:text-white/90">United States</p>
                    </div>
                    <div>
                        <p class="text-xs text-gray-500 dark:text-gray-400">City / State</p>
                        <p class="mt-1 text-sm font-medium text-gray-800 dark:text-white/90">Phoenix, Arizona, United States</p>
                    </div>
                    <div>
                        <p class="text-xs text-gray-500 dark:text-gray-400">Postal Code</p>
                        <p class="mt-1 text-sm font-medium text-gray-800 dark:text-white/90">ERT 2489</p>
                    </div>
                    <div>
                        <p class="text-xs text-gray-500 dark:text-gray-400">TAX ID</p>
                        <p class="mt-1 text-sm font-medium text-gray-800 dark:text-white/90">AS4568384</p>
                    </div>
                </div>
                <x-base.button variant="outline" size="sm" @click="addressOpen = true">
                    <x-lucide-pencil class="h-4 w-4" /> Edit
                </x-base.button>
            </div>
        </x-shared.component-card>

        <!-- Edit Personal Modal -->
        <x-base.modal x-model="editOpen" title="Edit Personal Information">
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
                <div class="sm:col-span-2">
                    <x-base.label>Bio</x-base.label>
                    <x-base.input value="Team Manager & Lead Frontend Architect" />
                </div>
            </div>
            <x-slot:footer>
                <x-base.button variant="outline" size="sm" @click="editOpen = false">Cancel</x-base.button>
                <x-base.button size="sm" @click="editOpen = false; $store.toast.success('Profile updated', 'Personal information saved.')">Save Changes</x-base.button>
            </x-slot:footer>
        </x-base.modal>

        <!-- Edit Address Modal -->
        <x-base.modal x-model="addressOpen" title="Edit Address">
            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                <div>
                    <x-base.label>Country</x-base.label>
                    <x-base.input value="United States" />
                </div>
                <div>
                    <x-base.label>City / State</x-base.label>
                    <x-base.input value="Phoenix, Arizona" />
                </div>
                <div>
                    <x-base.label>Postal Code</x-base.label>
                    <x-base.input value="ERT 2489" />
                </div>
                <div>
                    <x-base.label>TAX ID</x-base.label>
                    <x-base.input value="AS4568384" />
                </div>
            </div>
            <x-slot:footer>
                <x-base.button variant="outline" size="sm" @click="addressOpen = false">Cancel</x-base.button>
                <x-base.button size="sm" @click="addressOpen = false; $store.toast.success('Address updated', 'Location details saved.')">Save Changes</x-base.button>
            </x-slot:footer>
        </x-base.modal>
    </div>
</x-layouts.admin>
