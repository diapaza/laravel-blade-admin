<div {{ $attributes->merge(['class' => 'mb-6 rounded-2xl border border-gray-200 p-5 dark:border-gray-800 lg:p-6']) }}>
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
                <x-base.social-button provider="facebook" href="https://www.facebook.com/PimjoHQ" :icon-only="true" label="Facebook" />
                <x-base.social-button provider="x" href="https://x.com/PimjoHQ" :icon-only="true" label="X" />
                <x-base.social-button provider="linkedin" href="https://www.linkedin.com/company/pimjo/" :icon-only="true" label="LinkedIn" />
            </div>
        </div>

        <x-base.button variant="outline" size="sm" class="shrink-0 rounded-full" @click="personalOpen = true">
            <x-lucide-pencil class="h-4 w-4" /> Edit
        </x-base.button>
    </div>
</div>
