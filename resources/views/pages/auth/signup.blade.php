<x-layouts.auth title="Sign Up">
    <div class="space-y-6">
        <div>
            <a href="{{ route('dashboard') }}" wire:navigate class="inline-flex items-center gap-1.5 text-sm text-gray-500 hover:text-gray-700 dark:text-gray-400">
                <x-lucide-arrow-left class="h-4 w-4" /> Back to dashboard
            </a>
            <h1 class="mt-4 text-2xl font-bold text-gray-900 dark:text-white">Sign Up</h1>
            <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">Create your account to get started.</p>
        </div>

        <div class="grid grid-cols-1 gap-3 sm:grid-cols-2" x-data>
            <x-base.button variant="outline" class="w-full" @click="$store.toast.info('Google OAuth', 'Demo social signup clicked.')">
                <x-lucide-chrome class="h-4 w-4" /> Sign up with Google
            </x-base.button>
            <x-base.button variant="outline" class="w-full" @click="$store.toast.info('GitHub OAuth', 'Demo social signup clicked.')">
                <x-lucide-github class="h-4 w-4" /> Sign up with GitHub
            </x-base.button>
        </div>

        <x-base.divider label="OR" />

        <form class="space-y-4" x-data @submit.prevent="$store.toast.success('Account created', 'Demo registration submitted.')">
            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                <div>
                    <x-base.label :required="true">First Name</x-base.label>
                    <x-base.input placeholder="John" />
                </div>
                <div>
                    <x-base.label :required="true">Last Name</x-base.label>
                    <x-base.input placeholder="Doe" />
                </div>
            </div>
            <div>
                <x-base.label :required="true">Email</x-base.label>
                <x-base.input type="email" placeholder="john@company.com" />
            </div>
            <div>
                <x-base.label :required="true">Password</x-base.label>
                <x-base.password-input placeholder="Create a password" />
            </div>
            <x-base.checkbox label="I agree to the Terms and Conditions" />
            <x-base.button type="submit" class="w-full">Create Account</x-base.button>
        </form>

        <p class="text-center text-sm text-gray-500 dark:text-gray-400">
            Already have an account?
            <a href="{{ route('auth.signin') }}" wire:navigate class="font-medium text-brand-500 hover:text-brand-600">Sign In</a>
        </p>
    </div>
</x-layouts.auth>
