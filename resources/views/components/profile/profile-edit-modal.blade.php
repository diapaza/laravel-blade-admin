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
