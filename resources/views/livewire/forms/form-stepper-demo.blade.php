@php
    $steps = [
        1 => ['title' => 'Account', 'subtitle' => 'Your details', 'icon' => 'circle-user'],
        2 => ['title' => 'Workspace', 'subtitle' => 'Team setup', 'icon' => 'settings'],
        3 => ['title' => 'Verify', 'subtitle' => 'OTP code', 'icon' => 'mail'],
        4 => ['title' => 'Confirm', 'subtitle' => 'Review & launch', 'icon' => 'check'],
    ];
@endphp

<div class="space-y-6">
    <!-- Step Indicators -->
    <div class="flex items-center justify-between gap-2">
        @foreach ($steps as $num => $meta)
            <div class="flex flex-1 items-center gap-2">
                <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full text-xs font-semibold {{ $step >= $num ? 'bg-brand-500 text-white' : 'bg-gray-200 text-gray-600 dark:bg-gray-800 dark:text-gray-400' }}">
                    <x-dynamic-component :component="'lucide-' . $meta['icon']" class="h-4 w-4" />
                </span>
                <span class="hidden flex-col sm:flex">
                    <span class="text-sm font-medium {{ $step >= $num ? 'text-gray-800 dark:text-white' : 'text-gray-400' }}">{{ $meta['title'] }}</span>
                    <span class="text-[11px] {{ $step >= $num ? 'text-gray-500 dark:text-gray-400' : 'text-gray-400' }}">{{ $meta['subtitle'] }}</span>
                </span>
                @if ($num < 4)
                    <span class="h-0.5 flex-1 {{ $step > $num ? 'bg-brand-500' : 'bg-gray-200 dark:bg-gray-800' }}"></span>
                @endif
            </div>
        @endforeach
    </div>

    <!-- Step Content -->
    <div class="rounded-xl border border-gray-200 bg-white p-5 dark:border-gray-800 dark:bg-white/[0.02]">
        @if ($step === 1)
            <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
                <div>
                    <x-base.label for="step-name" required>Full Name</x-base.label>
                    <x-base.input id="step-name" wire:model="fullName" placeholder="Elena Rostova" :error="$errors->has('fullName')" />
                    @error('fullName') <p class="mt-1 text-xs text-error-500">{{ $message }}</p> @enderror
                </div>
                <div>
                    <x-base.label for="step-email" required>Work Email</x-base.label>
                    <x-base.input id="step-email" wire:model="email" type="email" placeholder="elena@company.com" :error="$errors->has('email')" />
                    @error('email') <p class="mt-1 text-xs text-error-500">{{ $message }}</p> @enderror
                </div>
            </div>
        @elseif ($step === 2)
            <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
                <div>
                    <x-base.label for="step-org" required>Organization</x-base.label>
                    <x-base.input id="step-org" wire:model="organization" placeholder="Acme Corp" :error="$errors->has('organization')" />
                    @error('organization') <p class="mt-1 text-xs text-error-500">{{ $message }}</p> @enderror
                </div>
                <div>
                    <x-base.label for="step-role" required>Role</x-base.label>
                    <x-base.select id="step-role" wire:model="role" placeholder="Select role" :options="[
                        ['value' => 'Admin', 'label' => 'Administrator'],
                        ['value' => 'Engineer', 'label' => 'Software Engineer'],
                        ['value' => 'Designer', 'label' => 'Product Designer'],
                        ['value' => 'Manager', 'label' => 'Team Manager'],
                    ]" />
                    @error('role') <p class="mt-1 text-xs text-error-500">{{ $message }}</p> @enderror
                </div>
            </div>
        @elseif ($step === 3)
            <div class="flex flex-col items-center py-2 text-center">
                <p class="text-sm font-medium text-gray-800 dark:text-white/90">
                    Enter the 6-digit verification code sent to
                    <span class="text-brand-500">{{ $email ?: 'your email' }}</span>
                </p>
                <p class="mt-1 text-theme-xs text-gray-500 dark:text-gray-400">
                    Use demo code <strong class="text-gray-800 dark:text-white/90">123456</strong> to continue.
                </p>

                <div class="mt-5">
                    <x-base.otp-input :length="6" wire:model="otp" />
                </div>

                @error('otp')
                    <p class="mt-2 text-theme-xs text-error-500">{{ $message }}</p>
                @enderror
            </div>
        @else
            <div class="space-y-4">
                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                    @foreach ([
                        'Full Name' => $fullName,
                        'Work Email' => $email,
                        'Organization' => $organization,
                        'Role' => $role,
                    ] as $label => $value)
                        <div>
                            <p class="text-xs text-gray-500 dark:text-gray-400">{{ $label }}</p>
                            <p class="mt-1 text-sm font-medium text-gray-800 dark:text-white/90">{{ $value ?: '—' }}</p>
                        </div>
                    @endforeach
                </div>
                <div class="pt-2">
                    <x-base.checkbox wire:model="acceptTerms" label="I confirm that the workspace details above are accurate." />
                    @error('acceptTerms')
                        <p class="mt-1 text-xs text-error-500">{{ $message }}</p>
                    @enderror
                </div>
            </div>
        @endif
    </div>

    <div class="flex items-center justify-between">
        <x-base.button size="sm" variant="outline" wire:click="prevStep" :disabled="$step === 1">Back</x-base.button>

        <div class="flex items-center gap-2">
            <x-base.button size="sm" variant="outline" wire:click="resetWizard">Reset</x-base.button>
            @if ($step < 4)
                <x-base.button size="sm" wire:click="nextStep">Continue</x-base.button>
            @else
                <x-base.button size="sm" wire:click="finish">Create Workspace</x-base.button>
            @endif
        </div>
    </div>
</div>
