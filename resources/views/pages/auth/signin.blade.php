<x-layouts.auth
    title="Sign In"
    description="Enter your email and password to sign in!"
>
    <div class="grid grid-cols-1 gap-3 sm:grid-cols-2 sm:gap-5">
        <x-base.button
            variant="secondary"
            class="w-full"
            @click="$store.toast.info('Google OAuth', 'Demo social login clicked.')"
        >
            <x-icons.google /> Sign in with Google
        </x-base.button>
        <x-base.button
            variant="secondary"
            class="w-full"
            @click="$store.toast.info('X OAuth', 'Demo social login clicked.')"
        >
            <x-icons.x-logo /> Sign in with X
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

    <form @submit.prevent="$store.toast.success('Signed in', 'Demo authentication submitted.')">
        <div class="space-y-5">
            <x-base.form-field label="Email" label-for="email" required>
                <x-base.input id="email" type="email" name="email" placeholder="info@gmail.com" />
            </x-base.form-field>

            <x-base.form-field label="Password" label-for="password" required>
                <x-base.password-input id="password" name="password" placeholder="Enter your password" />
            </x-base.form-field>

            <div class="flex items-center justify-between">
                <x-base.checkbox label="Keep me logged in" />
                <a href="#" class="text-sm text-brand-500 hover:text-brand-600 dark:text-brand-400">
                    Forgot password?
                </a>
            </div>

            <x-base.button type="submit" class="w-full">Sign In</x-base.button>
        </div>
    </form>

    <div class="mt-5">
        <p class="text-center text-sm font-normal text-gray-700 dark:text-gray-400 sm:text-start">
            Don't have an account?
            <a href="{{ route('auth.signup') }}" wire:navigate class="text-brand-500 hover:text-brand-600 dark:text-brand-400">
                Sign Up
            </a>
        </p>
    </div>
</x-layouts.auth>
