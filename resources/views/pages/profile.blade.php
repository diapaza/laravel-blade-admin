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

        <x-profile.profile-card />
        <x-profile.personal-info-card />
        <x-profile.address-card />

        <x-profile.profile-edit-modal />
        <x-profile.address-edit-modal />
    </div>
</x-layouts.admin>
