<x-layouts.auth title="404 Not Found">
    <div class="text-center">
        <p class="text-sm font-semibold uppercase tracking-widest text-brand-500">Error 404</p>
        <h1 class="mt-2 text-4xl font-bold text-gray-900 dark:text-white">Page Not Found</h1>
        <p class="mt-3 text-sm text-gray-500 dark:text-gray-400">
            We can't seem to find the page you are looking for.
        </p>
        <div class="mt-6">
            <a href="{{ route('dashboard') }}" wire:navigate>
                <x-base.button>Back to Dashboard</x-base.button>
            </a>
        </div>
    </div>
</x-layouts.auth>
