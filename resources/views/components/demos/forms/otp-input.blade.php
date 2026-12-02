<div class="space-y-6">
    <div>
        <x-base.label>Verification Code (6 digits, paste supported)</x-base.label>
        <x-base.otp-input :length="6" :separator-after="3" state="success" />
        <p class="mt-2 text-theme-xs text-gray-500 dark:text-gray-400">
            Entered value: <strong class="font-semibold text-gray-800 dark:text-white/90">123456</strong>
            <span class="ml-2 text-gray-400">(Try code 123456)</span>
        </p>
    </div>

    <div>
        <x-base.label>Masked PIN (4 digits)</x-base.label>
        <x-base.otp-input :length="4" :mask="true" />
    </div>

    <div class="flex flex-wrap items-end gap-6">
        <div>
            <x-base.label>Alphanumeric (4 chars)</x-base.label>
            <x-base.otp-input :length="4" type="alphanumeric" />
        </div>
        <div>
            <x-base.label>Disabled</x-base.label>
            <x-base.otp-input :length="4" :disabled="true" />
        </div>
    </div>
</div>
