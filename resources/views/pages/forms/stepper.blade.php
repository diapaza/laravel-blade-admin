<x-layouts.admin title="Form Stepper">
    <x-shared.page-breadcrumb pageTitle="Form Stepper" />

    <div class="space-y-6">
        <x-shared.component-card
            title="Account Onboarding Wizard"
            desc="Multi-step form with per-step validation and OTP verification."
        >
            <livewire:forms.form-stepper-demo />
        </x-shared.component-card>

        <x-shared.component-card title="Vertical Non-Linear Stepper">
            <div
                x-data="{ active: 'shipping' }"
                class="flex flex-col gap-6 sm:flex-row"
            >
                <div class="flex flex-row gap-3 sm:w-56 sm:flex-col">
                    @foreach ([
                        'shipping' => ['Shipping', 'Delivery destination'],
                        'payment' => ['Payment', 'Billing method'],
                        'review' => ['Review', 'Final summary'],
                    ] as $value => [$title, $subtitle])
                        <button
                            type="button"
                            @click="active = @js($value)"
                            class="flex flex-1 items-center gap-3 rounded-xl px-3 py-2.5 text-left transition-colors sm:flex-none"
                            :class="active === @js($value) ? 'bg-brand-50/70 dark:bg-brand-500/10' : 'hover:bg-gray-50 dark:hover:bg-white/[0.03]'"
                        >
                            <span
                                class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full border text-xs font-semibold"
                                :class="active === @js($value) ? 'border-brand-500 bg-brand-50 text-brand-600 dark:bg-brand-500/15 dark:text-brand-400' : 'border-gray-300 text-gray-500 dark:border-gray-700 dark:text-gray-400'"
                            >{{ $loop->iteration }}</span>
                            <span class="min-w-0">
                                <span class="block text-sm font-medium" :class="active === @js($value) ? 'text-brand-600 dark:text-brand-400' : 'text-gray-800 dark:text-white/90'">{{ $title }}</span>
                                <span class="block text-xs text-gray-500 dark:text-gray-400">{{ $subtitle }}</span>
                            </span>
                        </button>
                    @endforeach
                </div>

                <div class="flex-1 rounded-xl border border-gray-200 bg-white p-5 dark:border-gray-800 dark:bg-white/[0.02]">
                    <div x-show="active === 'shipping'">
                        <h4 class="text-sm font-semibold text-gray-800 dark:text-white/90">Shipping Address</h4>
                        <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
                            In non-linear mode, users can jump freely between any steps in any order.
                        </p>
                    </div>
                    <div x-show="active === 'payment'" x-cloak>
                        <h4 class="text-sm font-semibold text-gray-800 dark:text-white/90">Payment Method</h4>
                        <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
                            Configure credit card, bank transfer, or invoice billing options here.
                        </p>
                    </div>
                    <div x-show="active === 'review'" x-cloak>
                        <h4 class="text-sm font-semibold text-gray-800 dark:text-white/90">Order Review</h4>
                        <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
                            Verify items, shipping speed, and totals before placing the order.
                        </p>
                    </div>

                    <div class="mt-6 flex justify-end gap-3">
                        <x-base.button size="sm" variant="outline" ::disabled="active === 'shipping'" @click="active = active === 'review' ? 'payment' : 'shipping'">Previous</x-base.button>
                        <x-base.button size="sm" ::disabled="active === 'review'" @click="active = active === 'shipping' ? 'payment' : 'review'">Next Step</x-base.button>
                    </div>
                </div>
            </div>
        </x-shared.component-card>
    </div>
</x-layouts.admin>
