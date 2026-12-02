<x-layouts.auth
    title="Sign Up"
    description="Enter your email and password to sign up!"
>
    <div class="grid grid-cols-1 gap-3 sm:grid-cols-2 sm:gap-5">
        <x-base.button
            variant="secondary"
            class="w-full"
            @click="$store.toast.info('Google OAuth', 'Demo social signup clicked.')"
        >
            <x-icons.google /> Sign up with Google
        </x-base.button>
        <x-base.button
            variant="secondary"
            class="w-full"
            @click="$store.toast.info('X OAuth', 'Demo social signup clicked.')"
        >
            <x-icons.x-logo /> Sign up with X
        </x-base.button>
    </div>

    <div class="relative py-3 sm:py-5">
        <div class="absolute inset-0 flex items-center">
            <div class="w-full border-t border-gray-200 dark:border-gray-800"></div>
        </div>
        <div class="relative flex justify-center text-sm">
            <span class="bg-white p-2 text-gray-400 dark:bg-gray-900 sm:px-5 sm:py-2">Or</span>
        </div>
    </div>

    <form @submit.prevent="$store.toast.success('Account created', 'Demo registration submitted.')">
        <div class="space-y-5">
            <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
                <x-base.form-field label="First Name" label-for="fname" required>
                    <x-base.input id="fname" type="text" name="fname" placeholder="Enter your first name" />
                </x-base.form-field>
                <x-base.form-field label="Last Name" label-for="lname" required>
                    <x-base.input id="lname" type="text" name="lname" placeholder="Enter your last name" />
                </x-base.form-field>
            </div>

            <x-base.form-field label="Email" label-for="signup-email" required>
                <x-base.input id="signup-email" type="email" name="email" placeholder="Enter your email" />
            </x-base.form-field>

            <x-base.form-field label="Password" label-for="signup-password" required>
                <x-base.password-input id="signup-password" name="password" placeholder="Enter your password" />
            </x-base.form-field>

            <div>
                <x-base.checkbox>
                    <p class="inline-block font-normal text-gray-500 dark:text-gray-400">
                        By creating an account means you agree to the
                        <span class="text-gray-800 dark:text-white/90">Terms and Conditions,</span>
                        and our
                        <span class="text-gray-800 dark:text-white">Privacy Policy</span>
                    </p>
                </x-base.checkbox>
            </div>

            <x-base.button type="submit" class="w-full">Sign Up</x-base.button>
        </div>
    </form>

    <div class="mt-5">
        <p class="text-center text-sm font-normal text-gray-700 dark:text-gray-400 sm:text-start">
            Already have an account?
            <a href="{{ route('auth.signin') }}" wire:navigate class="text-brand-500 hover:text-brand-600 dark:text-brand-400">
                Sign In
            </a>
        </p>
    </div>
</x-layouts.auth>
