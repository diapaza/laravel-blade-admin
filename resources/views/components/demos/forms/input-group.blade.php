<div class="space-y-6">
    <div>
        <x-base.label>Email</x-base.label>
        <div class="flex h-11 w-full items-center overflow-hidden rounded-lg border border-gray-300 bg-transparent shadow-theme-xs focus-within:border-brand-300 focus-within:ring-3 focus-within:ring-brand-500/10 dark:border-gray-700 dark:bg-gray-900">
            <span class="inline-flex items-center px-3.5 text-gray-500 dark:text-gray-400">
                <x-lucide-mail class="h-4 w-4" />
            </span>
            <input type="email" placeholder="info@gmail.com" class="h-full w-full bg-transparent pr-3 text-sm text-gray-800 outline-none placeholder:text-gray-400 dark:text-white/90" />
        </div>
    </div>

    <div>
        <x-base.label>Phone</x-base.label>
        <x-base.input-group prefix="US">
            <input type="tel" placeholder="+1 (555) 000-0000" class="h-full w-full bg-transparent px-3 text-sm text-gray-800 outline-none dark:text-white/90" />
        </x-base.input-group>
    </div>

    <div>
        <x-base.label>Phone</x-base.label>
        <x-base.input-group suffix="US">
            <input type="tel" placeholder="+1 (555) 000-0000" class="h-full w-full bg-transparent px-3 text-sm text-gray-800 outline-none dark:text-white/90" />
        </x-base.input-group>
    </div>

    <div>
        <x-base.label>URL</x-base.label>
        <x-base.input-group prefix="http://">
            <input type="url" placeholder="www.tailadmin.com" class="h-full w-full bg-transparent px-3 text-sm text-gray-800 outline-none dark:text-white/90" />
        </x-base.input-group>
    </div>

    <div>
        <x-base.label>Website</x-base.label>
        <div class="flex">
            <div class="min-w-0 flex-1">
                <x-base.input value="www.tailadmin.com" class="!rounded-r-none" />
            </div>
            <x-base.copy-button value="www.tailadmin.com" label="Copy" copied-label="Copied!" class="[&>button]:!h-11 [&>button]:!rounded-l-none [&>button]:!rounded-r-lg" />
        </div>
    </div>
</div>
