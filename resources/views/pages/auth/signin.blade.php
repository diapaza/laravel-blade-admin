<x-layouts.auth title="Sign In">
    <div class="space-y-6">
        <div>
            <a href="{{ route('dashboard') }}" wire:navigate class="inline-flex items-center gap-1.5 text-sm text-gray-500 hover:text-gray-700 dark:text-gray-400">
                <x-lucide-arrow-left class="h-4 w-4" /> Back to dashboard
            </a>
            <h1 class="mt-4 text-2xl font-bold text-gray-900 dark:text-white">Sign In</h1>
            <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">Enter your email and password to sign in.</p>
        </div>

        <div class="grid grid-cols-1 gap-3 sm:grid-cols-2" x-data>
            <x-base.button variant="outline" class="w-full" @click="$store.toast.info('Google OAuth', 'Demo social login clicked.')">
                <x-lucide-chrome class="h-4 w-4" /> Sign in with Google
            </x-base.button>
            <x-base.button variant="outline" class="w-full" @click="$store.toast.info('GitHub OAuth', 'Demo social login clicked.')">
                <x-lucide-github class="h-4 w-4" /> Sign in with GitHub
            </x-base.button>
        </div>

        <x-base.divider label="OR" />

        <form class="space-y-4" x-data @submit.prevent="$store.toast.success('Signed in', 'Demo authentication submitted.')">
            <div>
                <x-base.label :required="true">Email</x-base.label>
                <x-base.input type="email" placeholder="info@gmail.com" />
            </div>
            <div>
                <x-base.label :required="true">Password</x-base.label>
                <x-base.password-input placeholder="Enter your password" />
            </div>
            <div class="flex items-center justify-between">
                <x-base.checkbox label="Keep me logged in" />
                <a href="#" class="text-sm font-medium text-brand-500 hover:text-brand-600">Forgot password?</a>
            </div>
            <x-base.button type="submit" class="w-full">Sign In</x-base.button>
        </form>

        <p class="text-center text-sm text-gray-500 dark:text-gray-400">
            Don't have an account?
            <a href="{{ route('auth.signup') }}" wire:navigate class="font-medium text-brand-500 hover:text-brand-600">Sign Up</a>
        </p>
    </div>
</x-layouts.auth>
