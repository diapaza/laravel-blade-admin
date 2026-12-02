@php
    $tabs = [
        ['value' => 'general', 'label' => 'General', 'icon' => 'settings'],
        ['value' => 'notifications', 'label' => 'Notifications', 'icon' => 'bell', 'badge' => 3],
        ['value' => 'security', 'label' => 'Security', 'icon' => 'shield-check'],
    ];
@endphp

<div x-data="{ active: 'general', twoFactor: true }">
    <x-base.tabs :tabs="$tabs" default="general">
        <div x-show="active === 'general'" class="space-y-5">
            <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
                <div>
                    <x-base.label for="ws-name">Workspace Name</x-base.label>
                    <x-base.input id="ws-name" value="TailAdmin Studio" />
                </div>
                <div>
                    <x-base.label for="ws-email">Support Email</x-base.label>
                    <x-base.input id="ws-email" type="email" value="support@tailadmin.dev" />
                </div>
            </div>
            <div class="flex justify-end">
                <x-base.button size="sm" @click="$store.toast.success('General settings saved')">Save General</x-base.button>
            </div>
        </div>

        <div x-show="active === 'notifications'" x-cloak class="space-y-4">
            <div class="flex flex-col gap-3">
                <x-base.checkbox label="Email notifications for new orders" :checked="true" />
                <x-base.checkbox label="Weekly analytics digest report" :checked="true" />
                <x-base.checkbox label="Instant alerts for suspicious sign-ins" :checked="true" />
            </div>
            <div class="flex justify-end">
                <x-base.button size="sm" @click="$store.toast.success('Notification preferences saved')">Save Preferences</x-base.button>
            </div>
        </div>

        <div x-show="active === 'security'" x-cloak class="space-y-4">
            <div class="flex flex-wrap items-center justify-between gap-3 rounded-xl border border-gray-200 bg-gray-50/70 p-4 dark:border-gray-800 dark:bg-white/[0.02]">
                <div>
                    <p class="text-sm font-medium text-gray-800 dark:text-white/90">Two-Factor Authentication</p>
                    <p class="text-theme-xs text-gray-500 dark:text-gray-400">Protect workspace members with an extra verification step.</p>
                </div>
                <x-base.badge color="success" size="sm">
                    <span x-text="twoFactor ? 'Enabled' : 'Disabled'">Enabled</span>
                </x-base.badge>
            </div>
            <x-base.checkbox x-model="twoFactor" label="Require 2FA for all admin users" :checked="true" />
            <div class="flex justify-end">
                <x-base.button size="sm" @click="$store.toast.success('Security policy updated')">Update Security</x-base.button>
            </div>
        </div>
    </x-base.tabs>
</div>
