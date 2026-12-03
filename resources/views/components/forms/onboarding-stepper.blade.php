@php
    $steps = [
        1 => ['title' => 'Account', 'subtitle' => 'Your details', 'icon' => 'circle-user'],
        2 => ['title' => 'Workspace', 'subtitle' => 'Team setup', 'icon' => 'settings'],
        3 => ['title' => 'Verify', 'subtitle' => 'OTP code', 'icon' => 'mail'],
        4 => ['title' => 'Confirm', 'subtitle' => 'Review & launch', 'icon' => 'check'],
    ];
@endphp

<div x-data="formStepper()" class="space-y-6">
    <!-- Step Indicators -->
    <div class="flex items-center justify-between gap-2">
        @foreach ($steps as $num => $meta)
            <div class="flex flex-1 items-center gap-2">
                <span
                    class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full text-xs font-semibold transition-colors"
                    :class="step >= {{ $num }} ? 'bg-brand-500 text-white' : 'bg-gray-200 text-gray-600 dark:bg-gray-800 dark:text-gray-400'"
                >
                    <x-dynamic-component :component="'lucide-' . $meta['icon']" class="h-4 w-4" />
                </span>
                <span class="hidden flex-col sm:flex">
                    <span
                        class="text-sm font-medium"
                        :class="step >= {{ $num }} ? 'text-gray-800 dark:text-white' : 'text-gray-400'"
                    >{{ $meta['title'] }}</span>
                    <span
                        class="text-[11px]"
                        :class="step >= {{ $num }} ? 'text-gray-500 dark:text-gray-400' : 'text-gray-400'"
                    >{{ $meta['subtitle'] }}</span>
                </span>
                @if ($num < 4)
                    <span
                        class="h-0.5 flex-1 transition-colors"
                        :class="step > {{ $num }} ? 'bg-brand-500' : 'bg-gray-200 dark:bg-gray-800'"
                    ></span>
                @endif
            </div>
        @endforeach
    </div>

    <!-- Step Content -->
    <div class="rounded-xl border border-gray-200 bg-white p-5 dark:border-gray-800 dark:bg-white/[0.02]">
        <div x-show="step === 1" class="grid grid-cols-1 gap-5 sm:grid-cols-2">
            <div>
                <x-base.label for="step-name" required>Full Name</x-base.label>
                <x-base.input
                    id="step-name"
                    x-model="fullName"
                    placeholder="Elena Rostova"
                    ::class="errors.fullName ? 'border-error-500 focus:border-error-300 focus:ring-error-500/10' : ''"
                />
                <p x-show="errors.fullName" x-text="errors.fullName" class="mt-1 text-xs text-error-500"></p>
            </div>
            <div>
                <x-base.label for="step-email" required>Work Email</x-base.label>
                <x-base.input
                    id="step-email"
                    x-model="email"
                    type="email"
                    placeholder="elena@company.com"
                    ::class="errors.email ? 'border-error-500 focus:border-error-300 focus:ring-error-500/10' : ''"
                />
                <p x-show="errors.email" x-text="errors.email" class="mt-1 text-xs text-error-500"></p>
            </div>
        </div>

        <div x-show="step === 2" x-cloak class="grid grid-cols-1 gap-5 sm:grid-cols-2">
            <div>
                <x-base.label for="step-org" required>Organization</x-base.label>
                <x-base.input
                    id="step-org"
                    x-model="organization"
                    placeholder="Acme Corp"
                    ::class="errors.organization ? 'border-error-500 focus:border-error-300 focus:ring-error-500/10' : ''"
                />
                <p x-show="errors.organization" x-text="errors.organization" class="mt-1 text-xs text-error-500"></p>
            </div>
            <div>
                <x-base.label for="step-role" required>Role</x-base.label>
                <x-base.select
                    id="step-role"
                    x-model="role"
                    placeholder="Select role"
                    :options="[
                        ['value' => 'Admin', 'label' => 'Administrator'],
                        ['value' => 'Engineer', 'label' => 'Software Engineer'],
                        ['value' => 'Designer', 'label' => 'Product Designer'],
                        ['value' => 'Manager', 'label' => 'Team Manager'],
                    ]"
                />
                <p x-show="errors.role" x-text="errors.role" class="mt-1 text-xs text-error-500"></p>
            </div>
        </div>

        <div x-show="step === 3" x-cloak class="flex flex-col items-center py-2 text-center">
            <p class="text-sm font-medium text-gray-800 dark:text-white/90">
                Enter the 6-digit verification code sent to
                <span class="text-brand-500" x-text="email || 'your email'"></span>
            </p>
            <p class="mt-1 text-theme-xs text-gray-500 dark:text-gray-400">
                Use demo code <strong class="text-gray-800 dark:text-white/90">123456</strong> to continue.
            </p>

            <div class="mt-5">
                <x-base.otp-input :length="6" x-model="otp" />
            </div>

            <p x-show="errors.otp" x-text="errors.otp" class="mt-2 text-theme-xs text-error-500"></p>
        </div>

        <div x-show="step === 4" x-cloak class="space-y-4">
            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                <div>
                    <p class="text-xs text-gray-500 dark:text-gray-400">Full Name</p>
                    <p class="mt-1 text-sm font-medium text-gray-800 dark:text-white/90" x-text="fullName || '—'"></p>
                </div>
                <div>
                    <p class="text-xs text-gray-500 dark:text-gray-400">Work Email</p>
                    <p class="mt-1 text-sm font-medium text-gray-800 dark:text-white/90" x-text="email || '—'"></p>
                </div>
                <div>
                    <p class="text-xs text-gray-500 dark:text-gray-400">Organization</p>
                    <p class="mt-1 text-sm font-medium text-gray-800 dark:text-white/90" x-text="organization || '—'"></p>
                </div>
                <div>
                    <p class="text-xs text-gray-500 dark:text-gray-400">Role</p>
                    <p class="mt-1 text-sm font-medium text-gray-800 dark:text-white/90" x-text="role || '—'"></p>
                </div>
            </div>
            <div class="pt-2">
                <x-base.checkbox x-model="acceptTerms" label="I confirm that the workspace details above are accurate." />
                <p x-show="errors.acceptTerms" x-text="errors.acceptTerms" class="mt-1 text-xs text-error-500"></p>
            </div>
        </div>
    </div>

    <div class="flex items-center justify-between">
        <x-base.button size="sm" variant="outline" @click="prevStep()" ::disabled="step === 1">Back</x-base.button>

        <div class="flex items-center gap-2">
            <x-base.button size="sm" variant="outline" @click="resetWizard()">Reset</x-base.button>
            <x-base.button x-show="step < 4" size="sm" @click="nextStep()">Continue</x-base.button>
            <x-base.button x-show="step === 4" x-cloak size="sm" @click="finish()">Create Workspace</x-base.button>
        </div>
    </div>
</div>
