@php
    $tabs = [
        ['value' => 'overview', 'label' => 'Overview'],
        ['value' => 'activity', 'label' => 'Activity'],
        ['value' => 'members', 'label' => 'Members'],
    ];
@endphp

<x-base.tabs :tabs="$tabs" default="overview">
    <p x-show="active === 'overview'" class="text-sm leading-relaxed text-gray-600 dark:text-gray-400">
        Overview organizes high-level metrics and key project status into a single, easy-to-scan section. Use keyboard arrows (<code class="text-brand-500">←</code> / <code class="text-brand-500">→</code>) to switch tabs effortlessly.
    </p>
    <p x-show="active === 'activity'" x-cloak class="text-sm leading-relaxed text-gray-600 dark:text-gray-400">
        Recent activity logs show deployments, pull request merges, and team comments in chronological order.
    </p>
    <p x-show="active === 'members'" x-cloak class="text-sm leading-relaxed text-gray-600 dark:text-gray-400">
        Manage workspace collaborators, assign roles, and review pending invitations from this panel.
    </p>
</x-base.tabs>
