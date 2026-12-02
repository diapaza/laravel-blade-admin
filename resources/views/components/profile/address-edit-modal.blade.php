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
