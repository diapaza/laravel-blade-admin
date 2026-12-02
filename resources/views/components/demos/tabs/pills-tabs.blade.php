@php
    $tabs = [
        ['value' => 'inbox', 'label' => 'Inbox', 'icon' => 'mail', 'badge' => 12],
        ['value' => 'alerts', 'label' => 'Alerts', 'icon' => 'bell', 'badge' => 3],
        ['value' => 'team', 'label' => 'Team', 'icon' => 'users'],
        ['value' => 'archived', 'label' => 'Archived', 'disabled' => true],
    ];

    $labels = ['inbox' => 'Inbox', 'alerts' => 'Alerts', 'team' => 'Team'];
@endphp

<x-base.tabs :tabs="$tabs" variant="pills" default="inbox">
    <p class="text-sm leading-relaxed text-gray-600 dark:text-gray-400">
        Active section:
        <strong class="font-semibold text-gray-800 dark:text-white/90" x-text="@js($labels)[active]"></strong>.
        Pills variant provides a sleek segmented control look with optional icons, counters, and disabled states.
    </p>
</x-base.tabs>
