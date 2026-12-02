<x-layouts.admin title="Tabs">
    <x-shared.page-breadcrumb pageTitle="Tabs" />

    <div class="space-y-6">
        <div class="grid grid-cols-1 gap-6 lg:grid-cols-2">
            <!-- Basic -->
            <div x-data="{ active: 'overview' }">
                <x-shared.component-card title="Basic">
                    <div class="border-b border-gray-200 dark:border-gray-800">
                        <nav class="-mb-px flex gap-6">
                            @foreach (['overview' => 'Overview', 'activity' => 'Activity', 'members' => 'Members'] as $value => $label)
                                <button
                                    type="button"
                                    @click="active = @js($value)"
                                    class="border-b-2 px-1 pb-3 text-sm font-medium transition-colors"
                                    :class="active === @js($value) ? 'border-brand-500 text-brand-600 dark:text-brand-400' : 'border-transparent text-gray-500 hover:text-gray-700 dark:text-gray-400 dark:hover:text-gray-200'"
                                >
                                    {{ $label }}
                                </button>
                            @endforeach
                        </nav>
                    </div>

                    <div class="pt-4">
                        <p x-show="active === 'overview'" class="text-sm leading-relaxed text-gray-600 dark:text-gray-400">
                            Overview organizes high-level metrics and key project status into a single, easy-to-scan section. Use keyboard arrows (<code class="text-brand-500">←</code> / <code class="text-brand-500">→</code>) to switch tabs effortlessly.
                        </p>
                        <p x-show="active === 'activity'" x-cloak class="text-sm leading-relaxed text-gray-600 dark:text-gray-400">
                            Recent activity logs show deployments, pull request merges, and team comments in chronological order.
                        </p>
                        <p x-show="active === 'members'" x-cloak class="text-sm leading-relaxed text-gray-600 dark:text-gray-400">
                            Manage workspace collaborators, assign roles, and review pending invitations from this panel.
                        </p>
                    </div>
                </x-shared.component-card>
            </div>

            <!-- Dynamic -->
            <div
                x-data="{
                    nextId: 4,
                    active: 'tab-1',
                    tabs: [{ v: 'tab-1', l: 'Tab 1' }, { v: 'tab-2', l: 'Tab 2' }, { v: 'tab-3', l: 'Tab 3' }],
                    add() {
                        const key = 'tab-' + this.nextId;
                        this.tabs.push({ v: key, l: 'Tab ' + this.nextId });
                        this.active = key;
                        this.nextId++;
                    },
                    remove() {
                        if (this.tabs.length <= 1) return;
                        this.tabs = this.tabs.filter((tab) => tab.v !== this.active);
                        this.active = this.tabs[0].v;
                    },
                    get currentLabel() {
                        const found = this.tabs.find((tab) => tab.v === this.active);
                        return found ? found.l : '';
                    },
                }"
            >
                <x-shared.component-card title="Dynamic">
                    <div class="mb-4 flex flex-wrap items-center gap-2">
                        <x-base.button size="sm" @click="add()">Add Tab</x-base.button>
                        <x-base.button size="sm" variant="outline" ::disabled="tabs.length <= 1" @click="remove()">Remove Active</x-base.button>
                    </div>

                    <div class="custom-scrollbar overflow-x-auto border-b border-gray-200 dark:border-gray-800">
                        <nav class="-mb-px flex gap-4">
                            <template x-for="tab in tabs" :key="tab.v">
                                <button
                                    type="button"
                                    @click="active = tab.v"
                                    class="whitespace-nowrap border-b-2 px-2 pb-3 text-sm font-medium"
                                    :class="active === tab.v ? 'border-brand-500 text-brand-600 dark:text-brand-400' : 'border-transparent text-gray-500 hover:text-gray-700 dark:text-gray-400'"
                                    x-text="tab.l"
                                ></button>
                            </template>
                        </nav>
                    </div>

                    <div class="pt-4">
                        <div class="rounded-xl border border-gray-100 bg-gray-50/70 p-4 dark:border-gray-800 dark:bg-white/[0.02]">
                            <h4 class="text-sm font-semibold text-gray-800 dark:text-white/90" x-text="currentLabel"></h4>
                            <p class="mt-1 text-sm text-gray-600 dark:text-gray-400">
                                Content synchronized from the active array item. Add or remove tabs to test live reactivity.
                            </p>
                        </div>
                    </div>
                </x-shared.component-card>
            </div>

            <!-- Pills -->
            <div x-data="{ active: 'inbox' }">
                <x-shared.component-card title="Pills, Icons, Badges & Disabled">
                    <div class="flex flex-wrap items-center gap-1 rounded-lg bg-gray-100 p-1 dark:bg-gray-800">
                        @foreach ([
                            'inbox' => ['label' => 'Inbox', 'icon' => 'mail', 'badge' => 12],
                            'alerts' => ['label' => 'Alerts', 'icon' => 'bell', 'badge' => 3],
                            'team' => ['label' => 'Team', 'icon' => 'users', 'badge' => null],
                            'archived' => ['label' => 'Archived', 'icon' => null, 'badge' => null, 'disabled' => true],
                        ] as $value => $tab)
                            <button
                                type="button"
                                @if (empty($tab['disabled'])) @click="active = @js($value)" @endif
                                @disabled(! empty($tab['disabled']))
                                class="inline-flex items-center gap-1.5 rounded-md px-3 py-1.5 text-sm font-medium transition-all disabled:cursor-not-allowed disabled:opacity-50"
                                :class="active === @js($value) ? 'bg-white text-gray-900 shadow-theme-xs dark:bg-gray-900 dark:text-white' : 'text-gray-500 hover:text-gray-700 dark:text-gray-400 dark:hover:text-gray-200'"
                            >
                                @if (! empty($tab['icon']))
                                    <x-dynamic-component :component="'lucide-' . $tab['icon']" class="h-3.5 w-3.5" />
                                @endif
                                {{ $tab['label'] }}
                                @if (! empty($tab['badge']))
                                    <span class="ml-1 inline-flex h-5 min-w-5 items-center justify-center rounded-full bg-brand-50 px-1.5 text-[11px] font-semibold text-brand-600 dark:bg-brand-500/20 dark:text-brand-400">{{ $tab['badge'] }}</span>
                                @endif
                            </button>
                        @endforeach
                    </div>

                    <p class="pt-3 text-sm leading-relaxed text-gray-600 dark:text-gray-400">
                        Active section:
                        <strong class="font-semibold text-gray-800 dark:text-white/90" x-text="active.charAt(0).toUpperCase() + active.slice(1)"></strong>.
                        Pills variant provides a sleek segmented control look with optional icons, counters, and disabled states.
                    </p>
                </x-shared.component-card>
            </div>

            <!-- Vertical -->
            <div x-data="{ active: 'dashboard' }">
                <x-shared.component-card title="Vertical Orientation">
                    <div class="flex flex-col gap-4 sm:flex-row">
                        <div class="flex flex-row gap-1 rounded-lg bg-gray-100 p-1 dark:bg-gray-800 sm:w-44 sm:flex-col">
                            @foreach ([
                                'dashboard' => ['label' => 'Dashboard', 'icon' => 'layout-grid'],
                                'messages' => ['label' => 'Messages', 'icon' => 'mail', 'badge' => 5],
                                'preferences' => ['label' => 'Preferences', 'icon' => 'settings'],
                            ] as $value => $tab)
                                <button
                                    type="button"
                                    @click="active = @js($value)"
                                    class="inline-flex items-center gap-2 rounded-md px-3 py-2 text-left text-sm font-medium"
                                    :class="active === @js($value) ? 'bg-white text-gray-900 shadow-theme-xs dark:bg-gray-900 dark:text-white' : 'text-gray-500 dark:text-gray-400'"
                                >
                                    <x-dynamic-component :component="'lucide-' . $tab['icon']" class="h-4 w-4" />
                                    {{ $tab['label'] }}
                                    @if (! empty($tab['badge']))
                                        <span class="ml-auto inline-flex h-5 min-w-5 items-center justify-center rounded-full bg-brand-50 px-1.5 text-[11px] font-semibold text-brand-600 dark:bg-brand-500/20 dark:text-brand-400">{{ $tab['badge'] }}</span>
                                    @endif
                                </button>
                            @endforeach
                        </div>

                        <div class="flex-1 rounded-xl border border-gray-100 bg-gray-50/70 p-4 dark:border-gray-800 dark:bg-white/[0.02]">
                            <h4 class="text-sm font-semibold text-gray-800 dark:text-white/90" x-text="active.charAt(0).toUpperCase() + active.slice(1)"></h4>
                            <p class="mt-1 text-sm text-gray-600 dark:text-gray-400">
                                Vertical tabs work great for multi-section configuration screens and documentation sidebars.
                            </p>
                        </div>
                    </div>
                </x-shared.component-card>
            </div>
        </div>

        <!-- Workspace settings -->
        <div x-data="{ active: 'general', twoFactor: true }">
            <x-shared.component-card title="Workspace Settings" desc="Manage general preferences, notifications, and security.">
                <div class="border-b border-gray-200 dark:border-gray-800">
                    <nav class="-mb-px flex gap-6">
                        @foreach ([
                            'general' => ['label' => 'General', 'icon' => 'settings'],
                            'notifications' => ['label' => 'Notifications', 'icon' => 'bell', 'badge' => 3],
                            'security' => ['label' => 'Security', 'icon' => 'shield-check'],
                        ] as $value => $tab)
                            <button
                                type="button"
                                @click="active = @js($value)"
                                class="inline-flex items-center gap-2 border-b-2 px-1 pb-3 text-sm font-medium"
                                :class="active === @js($value) ? 'border-brand-500 text-brand-600 dark:text-brand-400' : 'border-transparent text-gray-500 dark:text-gray-400'"
                            >
                                <x-dynamic-component :component="'lucide-' . $tab['icon']" class="h-4 w-4" />
                                {{ $tab['label'] }}
                                @if (! empty($tab['badge']))
                                    <span class="inline-flex h-5 min-w-5 items-center justify-center rounded-full bg-brand-50 px-1.5 text-[11px] font-semibold text-brand-600 dark:bg-brand-500/20 dark:text-brand-400">{{ $tab['badge'] }}</span>
                                @endif
                            </button>
                        @endforeach
                    </nav>
                </div>

                <div class="pt-5">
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
                            <span
                                class="inline-flex items-center justify-center gap-1 rounded-full px-2.5 py-0.5 text-sm font-medium"
                                :class="twoFactor ? 'bg-success-50 text-success-600 dark:bg-success-500/15 dark:text-success-500' : 'bg-warning-50 text-warning-600 dark:bg-warning-500/15 dark:text-warning-400'"
                            >
                                <span x-text="twoFactor ? 'Enabled' : 'Disabled'">Enabled</span>
                            </span>
                        </div>
                        <x-base.checkbox x-model="twoFactor" label="Require 2FA for all admin users" :checked="true" />
                        <div class="flex justify-end">
                            <x-base.button size="sm" @click="$store.toast.success('Security policy updated')">Update Security</x-base.button>
                        </div>
                    </div>
                </div>
            </x-shared.component-card>
        </div>
    </div>
</x-layouts.admin>
