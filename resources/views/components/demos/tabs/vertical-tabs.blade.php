@php
    $tabs = [
        ['value' => 'dashboard', 'label' => 'Dashboard', 'icon' => 'layout-grid'],
        ['value' => 'messages', 'label' => 'Messages', 'icon' => 'mail', 'badge' => 5],
        ['value' => 'preferences', 'label' => 'Preferences', 'icon' => 'settings'],
    ];
@endphp

<x-base.tabs :tabs="$tabs" orientation="vertical" variant="pills" default="dashboard">
    @foreach (['Dashboard', 'Messages', 'Preferences'] as $label)
        <div x-show="active === @js(strtolower($label))" @if (! $loop->first) x-cloak @endif class="rounded-xl border border-gray-100 bg-gray-50/70 p-4 dark:border-gray-800 dark:bg-white/[0.02]">
            <h4 class="text-sm font-semibold text-gray-800 dark:text-white/90">{{ $label }}</h4>
            <p class="mt-1 text-sm text-gray-600 dark:text-gray-400">
                Vertical tabs work great for multi-section configuration screens and documentation sidebars.
            </p>
        </div>
    @endforeach
</x-base.tabs>
