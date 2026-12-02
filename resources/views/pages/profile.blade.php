<x-layouts.admin title="User Profile">
    <x-shared.page-breadcrumb pageTitle="User Profile" />

    <div
        x-data="{
            personalOpen: false,
            addressOpen: false,
            profile: {
                firstName: 'Musharof',
                lastName: 'Chowdhury',
                email: 'randomuser@pimjo.com',
                phone: '+09 363 398 46',
                bio: 'Team Manager',
                facebook: 'https://www.facebook.com/PimjoHQ',
                twitter: 'https://x.com/PimjoHQ',
                linkedin: 'https://www.linkedin.com/company/pimjo/',
                instagram: 'https://instagram.com/PimjoHQ',
            },
            address: {
                country: 'United States',
                cityState: 'Phoenix, Arizona, United States',
                postalCode: 'ERT 2489',
                taxId: 'AS4568384',
            },
            saveProfile() {
                this.personalOpen = false;
                window.$toast?.success('Profile updated', 'Personal information saved.');
            },
            saveAddress() {
                this.addressOpen = false;
                window.$toast?.success('Address updated', 'Location details saved.');
            },
        }"
        class="rounded-2xl border border-gray-200 bg-white p-5 dark:border-gray-800 dark:bg-white/[0.03] lg:p-6"
    >
        <h3 class="mb-5 text-lg font-semibold text-gray-800 dark:text-white/90 lg:mb-7">Profile</h3>

        <!-- Profile card -->
        <div class="mb-6 rounded-2xl border border-gray-200 p-5 dark:border-gray-800 lg:p-6">
            <div class="flex flex-col gap-5 xl:flex-row xl:items-center xl:justify-between">
                <div class="flex w-full flex-col items-center gap-6 xl:flex-row">
                    <div class="h-20 w-20 overflow-hidden rounded-full border border-gray-200 dark:border-gray-800">
                        <img src="/images/user/owner.jpg" alt="user" class="h-full w-full object-cover" />
                    </div>

                    <div class="order-3 xl:order-2">
                        <h4 class="mb-2 text-center text-lg font-semibold text-gray-800 dark:text-white/90 xl:text-left">
                            <span x-text="profile.firstName + ' ' + profile.lastName">Musharof Chowdhury</span>
                        </h4>
                        <div class="flex flex-col items-center gap-1 text-center xl:flex-row xl:gap-3 xl:text-left">
                            <p class="text-sm text-gray-500 dark:text-gray-400" x-text="profile.bio">Team Manager</p>
                            <span class="hidden h-3.5 w-px bg-gray-200 dark:bg-gray-800 xl:block"></span>
                            <p class="text-sm text-gray-500 dark:text-gray-400">Arizona, United States</p>
                        </div>
                    </div>

                    <div class="order-2 flex grow items-center gap-2 xl:order-3 xl:justify-end">
                        <a href="https://www.facebook.com/PimjoHQ" target="_blank" rel="noopener" class="social-button" aria-label="Facebook">
                            <x-icons.facebook class="fill-current" />
                        </a>
                        <a href="https://x.com/PimjoHQ" target="_blank" rel="noopener" class="social-button" aria-label="X">
                            <x-icons.x-logo class="fill-current" />
                        </a>
                        <a href="https://www.linkedin.com/company/pimjo/" target="_blank" rel="noopener" class="social-button" aria-label="LinkedIn">
                            <x-icons.linkedin class="fill-current" />
                        </a>
                    </div>
                </div>

                <x-base.button variant="outline" size="sm" class="shrink-0 rounded-full" @click="personalOpen = true">
                    <x-lucide-pencil class="h-4 w-4" /> Edit
                </x-base.button>
            </div>
        </div>

        <!-- Personal information -->
        <div class="mb-6 rounded-2xl border border-gray-200 p-5 dark:border-gray-800 lg:p-6">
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

        <!-- Address -->
        <div class="rounded-2xl border border-gray-200 p-5 dark:border-gray-800 lg:p-6">
            <div class="flex flex-col gap-6 lg:flex-row lg:items-start lg:justify-between">
                <div class="min-w-0 flex-1">
                    <h4 class="text-lg font-semibold text-gray-800 dark:text-white/90 lg:mb-6">Address</h4>
                    <div class="grid grid-cols-1 gap-4 lg:grid-cols-2 lg:gap-7 2xl:gap-x-32">
                        <div>
                            <p class="mb-2 text-xs leading-normal text-gray-500 dark:text-gray-400">Country</p>
                            <p class="text-sm font-medium text-gray-800 dark:text-white/90" x-text="address.country"></p>
                        </div>
                        <div>
                            <p class="mb-2 text-xs leading-normal text-gray-500 dark:text-gray-400">City/State</p>
                            <p class="text-sm font-medium text-gray-800 dark:text-white/90" x-text="address.cityState"></p>
                        </div>
                        <div>
                            <p class="mb-2 text-xs leading-normal text-gray-500 dark:text-gray-400">Postal Code</p>
                            <p class="text-sm font-medium text-gray-800 dark:text-white/90" x-text="address.postalCode"></p>
                        </div>
                        <div>
                            <p class="mb-2 text-xs leading-normal text-gray-500 dark:text-gray-400">TAX ID</p>
                            <p class="text-sm font-medium text-gray-800 dark:text-white/90" x-text="address.taxId"></p>
                        </div>
                    </div>
                </div>

                <x-base.button variant="outline" size="sm" class="shrink-0 rounded-full" @click="addressOpen = true">
                    <x-lucide-pencil class="h-4 w-4" /> Edit
                </x-base.button>
            </div>
        </div>

        <!-- Edit personal information modal -->
        <x-base.modal state="personalOpen" title="Edit Personal Information" size="lg">
            <p class="mb-6 text-sm text-gray-500 dark:text-gray-400 lg:mb-7">
                Update your details to keep your profile up-to-date.
            </p>

            <div class="custom-scrollbar max-h-[458px] overflow-y-auto">
                <div>
                    <h5 class="mb-5 text-lg font-medium text-gray-800 dark:text-white/90 lg:mb-6">Social Links</h5>
                    <div class="grid grid-cols-1 gap-x-6 gap-y-5 lg:grid-cols-2">
                        <div>
                            <x-base.label>Facebook</x-base.label>
                            <x-base.input type="text" x-model="profile.facebook" />
                        </div>
                        <div>
                            <x-base.label>X.com</x-base.label>
                            <x-base.input type="text" x-model="profile.twitter" />
                        </div>
                        <div>
                            <x-base.label>Linkedin</x-base.label>
                            <x-base.input type="text" x-model="profile.linkedin" />
                        </div>
                        <div>
                            <x-base.label>Instagram</x-base.label>
                            <x-base.input type="text" x-model="profile.instagram" />
                        </div>
                    </div>
                </div>

                <div class="mt-7">
                    <h5 class="mb-5 text-lg font-medium text-gray-800 dark:text-white/90 lg:mb-6">Personal Information</h5>
                    <div class="grid grid-cols-1 gap-x-6 gap-y-5 lg:grid-cols-2">
                        <div class="col-span-2 lg:col-span-1">
                            <x-base.label>First Name</x-base.label>
                            <x-base.input type="text" x-model="profile.firstName" />
                        </div>
                        <div class="col-span-2 lg:col-span-1">
                            <x-base.label>Last Name</x-base.label>
                            <x-base.input type="text" x-model="profile.lastName" />
                        </div>
                        <div class="col-span-2 lg:col-span-1">
                            <x-base.label>Email Address</x-base.label>
                            <x-base.input type="text" x-model="profile.email" />
                        </div>
                        <div class="col-span-2 lg:col-span-1">
                            <x-base.label>Phone</x-base.label>
                            <x-base.input type="text" x-model="profile.phone" />
                        </div>
                        <div class="col-span-2">
                            <x-base.label>Bio</x-base.label>
                            <x-base.input type="text" x-model="profile.bio" />
                        </div>
                    </div>
                </div>
            </div>

            <x-slot:footer>
                <x-base.button variant="outline" @click="personalOpen = false">Close</x-base.button>
                <x-base.button @click="saveProfile()">Save Changes</x-base.button>
            </x-slot:footer>
        </x-base.modal>

        <!-- Edit address modal -->
        <x-base.modal state="addressOpen" title="Edit Address" size="lg">
            <p class="mb-6 text-sm text-gray-500 dark:text-gray-400 lg:mb-7">
                Update your details to keep your profile up-to-date.
            </p>

            <div class="grid grid-cols-1 gap-x-6 gap-y-5 lg:grid-cols-2">
                <div>
                    <x-base.label>Country</x-base.label>
                    <x-base.input type="text" x-model="address.country" />
                </div>
                <div>
                    <x-base.label>City/State</x-base.label>
                    <x-base.input type="text" x-model="address.cityState" />
                </div>
                <div>
                    <x-base.label>Postal Code</x-base.label>
                    <x-base.input type="text" x-model="address.postalCode" />
                </div>
                <div>
                    <x-base.label>TAX ID</x-base.label>
                    <x-base.input type="text" x-model="address.taxId" />
                </div>
            </div>

            <x-slot:footer>
                <x-base.button variant="outline" @click="addressOpen = false">Close</x-base.button>
                <x-base.button @click="saveAddress()">Save Changes</x-base.button>
            </x-slot:footer>
        </x-base.modal>
    </div>
</x-layouts.admin>
