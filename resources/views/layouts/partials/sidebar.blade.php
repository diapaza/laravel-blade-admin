@php
    $menuGroups = \App\Data\MenuConfig::groups();
    $currentPath = '/' . ltrim(request()->path(), '/');

    $badgeClass = function (?string $color): string {
        return match ($color) {
            'info' => 'bg-sky-400/15 text-sky-300 ring-1 ring-inset ring-sky-400/25',
            'success' => 'bg-emerald-400/15 text-emerald-300 ring-1 ring-inset ring-emerald-400/25',
            'warning' => 'bg-amber-400/15 text-amber-300 ring-1 ring-inset ring-amber-400/25',
            'error' => 'bg-rose-500/20 text-rose-300 ring-1 ring-inset ring-rose-400/30',
            default => 'bg-white/10 text-white/85 ring-1 ring-inset ring-white/15',
        };
    };

    $dotClass = function (?string $color): string {
        return match ($color) {
            'info' => 'bg-sky-400',
            'success' => 'bg-emerald-400',
            'warning' => 'bg-amber-400',
            'error' => 'bg-rose-400',
            default => 'bg-brand-400',
        };
    };
@endphp

<aside
    x-data
    :class="{
        'lg:w-[290px]': $store.sidebar.isOpen,
        'lg:w-[90px]': !$store.sidebar.isExpanded && !$store.sidebar.isHovered,
        'translate-x-0 w-[290px]': $store.sidebar.isMobileOpen,
        '-translate-x-full': !$store.sidebar.isMobileOpen,
    }"
    class="fixed left-0 top-0 z-99999 mt-16 flex h-screen flex-col border-r border-sidebar-border bg-sidebar-bg px-5 text-sidebar-text transition-all duration-300 ease-in-out dark:bg-sidebar-bg-dark lg:mt-0 lg:translate-x-0"
    @mouseenter="$store.sidebar.setHovered(true)"
    @mouseleave="$store.sidebar.setHovered(false)"
>
    <!-- Brand Logo -->
    <div
        class="flex py-7"
        :class="!$store.sidebar.isExpanded && !$store.sidebar.isHovered ? 'lg:justify-center' : 'justify-start'"
    >
        <a href="/" wire:navigate class="flex items-center">
            <img
                x-show="$store.sidebar.isOpen"
                src="/images/logo/logo-dark.svg"
                alt="Logo"
                class="h-8 w-auto"
            />
            <img
                x-show="!$store.sidebar.isOpen"
                x-cloak
                src="/images/logo/logo-icon.svg"
                alt="Logo"
                class="h-8 w-8"
            />
        </a>
    </div>

    <!-- Scrollable Navigation -->
    <div class="no-scrollbar flex flex-1 flex-col overflow-y-auto pb-8" data-sidebar-scroll>
        <nav class="space-y-6">
            @foreach ($menuGroups as $groupIndex => $group)
                <div>
                    <h2
                        class="mb-3 flex text-xs uppercase leading-5 text-sidebar-muted"
                        :class="!$store.sidebar.isExpanded && !$store.sidebar.isHovered ? 'lg:justify-center' : 'justify-start'"
                    >
                        <span x-show="$store.sidebar.isOpen">{{ $group['title'] }}</span>
                        <span x-show="!$store.sidebar.isOpen" x-cloak>
                            <x-lucide-more-horizontal class="h-4 w-4" />
                        </span>
                    </h2>

                    <ul class="flex flex-col gap-1.5">
                        @foreach ($group['items'] as $itemIndex => $item)
                            @php
                                $key = $groupIndex . '-' . $itemIndex;
                                $hasSub = isset($item['subItems']);
                                $isSubActive = $hasSub && collect($item['subItems'])->contains(fn ($s) => $s['path'] === $currentPath);
                                $isDirectActive = !$hasSub && ($item['path'] ?? null) === $currentPath;
                                $badgeCount = $item['badge'] ?? ($hasSub ? collect($item['subItems'])->sum(fn ($s) => $s['badge'] ?? 0) : 0);
                                $badgeColor = $item['badgeColor'] ?? ($hasSub ? (collect($item['subItems'])->first(fn ($s) => isset($s['badge']))['badgeColor'] ?? 'primary') : 'primary');
                            @endphp

                            <li>
                                @if ($hasSub)
                                    <button
                                        type="button"
                                        class="menu-item group w-full"
                                        aria-expanded="{{ $isSubActive ? 'true' : 'false' }}"
                                        :aria-expanded="($store.sidebar.openSubmenu === '{{ $key }}' || {{ $isSubActive ? 'true' : 'false' }})"
                                        :class="[
                                            ($store.sidebar.openSubmenu === '{{ $key }}' || {{ $isSubActive ? 'true' : 'false' }}) ? 'menu-item-active' : 'menu-item-inactive',
                                            !$store.sidebar.isExpanded && !$store.sidebar.isHovered ? 'lg:justify-center' : 'lg:justify-start'
                                        ]"
                                        @click="$store.sidebar.toggleSubmenu('{{ $key }}')"
                                    >
                                        <span
                                            class="relative"
                                            :class="($store.sidebar.openSubmenu === '{{ $key }}' || {{ $isSubActive ? 'true' : 'false' }}) ? 'menu-item-icon-active' : 'menu-item-icon-inactive'"
                                        >
                                            <x-dynamic-component :component="'lucide-' . $item['icon']" class="h-5 w-5" />
                                            @if ($badgeCount > 0)
                                                <span
                                                    x-show="!$store.sidebar.isOpen"
                                                    x-cloak
                                                    class="absolute -right-1 -top-1 h-2 w-2 rounded-full ring-2 ring-sidebar-bg dark:ring-sidebar-bg-dark {{ $dotClass($badgeColor) }}"
                                                ></span>
                                            @endif
                                        </span>

                                        <span x-show="$store.sidebar.isOpen" class="menu-item-text whitespace-nowrap">
                                            {{ $item['name'] }}
                                        </span>

                                        <span x-show="$store.sidebar.isOpen" class="ml-auto flex items-center gap-2">
                                            @if ($badgeCount > 0)
                                                <span class="inline-flex h-5 min-w-5 items-center justify-center rounded-full px-1.5 text-[11px] font-medium tabular-nums {{ $badgeClass($badgeColor) }}">
                                                    {{ $badgeCount > 99 ? '99+' : $badgeCount }}
                                                </span>
                                            @endif
                                            <x-lucide-chevron-down
                                                class="h-4 w-4 transition-transform duration-200"
                                                x-bind:class="($store.sidebar.openSubmenu === '{{ $key }}' || {{ $isSubActive ? 'true' : 'false' }}) ? 'rotate-180 text-white' : ''"
                                            />
                                        </span>
                                    </button>

                                    <div
                                        x-show="($store.sidebar.openSubmenu === '{{ $key }}' || {{ $isSubActive ? 'true' : 'false' }}) && $store.sidebar.isOpen"
                                        x-collapse
                                        x-cloak
                                    >
                                        <ul class="ml-9 mt-1.5 space-y-1">
                                            @foreach ($item['subItems'] as $sub)
                                                @php $subActive = $sub['path'] === $currentPath; @endphp
                                                <li>
                                                    <a
                                                        href="{{ $sub['path'] }}"
                                                        wire:navigate
                                                        @click="$store.sidebar.closeMobile()"
                                                        class="menu-dropdown-item {{ $subActive ? 'menu-dropdown-item-active' : 'menu-dropdown-item-inactive' }}"
                                                        @if ($subActive) aria-current="page" @endif
                                                    >
                                                        <span class="whitespace-nowrap">{{ $sub['name'] }}</span>
                                                        @if (!empty($sub['badge']))
                                                            <span class="ml-auto inline-flex h-5 min-w-5 items-center justify-center rounded-full px-1.5 text-[11px] font-medium tabular-nums {{ $badgeClass($sub['badgeColor'] ?? 'primary') }}">
                                                                {{ $sub['badge'] > 99 ? '99+' : $sub['badge'] }}
                                                            </span>
                                                        @endif
                                                    </a>
                                                </li>
                                            @endforeach
                                        </ul>
                                    </div>
                                @else
                                    <a
                                        href="{{ $item['path'] }}"
                                        wire:navigate
                                        @click="$store.sidebar.closeMobile()"
                                        class="menu-item group {{ $isDirectActive ? 'menu-item-active' : 'menu-item-inactive' }}"
                                        :class="!$store.sidebar.isExpanded && !$store.sidebar.isHovered ? 'lg:justify-center' : 'lg:justify-start'"
                                        @if ($isDirectActive) aria-current="page" @endif
                                    >
                                        <span class="relative {{ $isDirectActive ? 'menu-item-icon-active' : 'menu-item-icon-inactive' }}">
                                            <x-dynamic-component :component="'lucide-' . $item['icon']" class="h-5 w-5" />
                                            @if ($badgeCount > 0)
                                                <span
                                                    x-show="!$store.sidebar.isOpen"
                                                    x-cloak
                                                    class="absolute -right-1 -top-1 h-2 w-2 rounded-full ring-2 ring-sidebar-bg dark:ring-sidebar-bg-dark {{ $dotClass($badgeColor) }}"
                                                ></span>
                                            @endif
                                        </span>

                                        <span x-show="$store.sidebar.isOpen" class="menu-item-text whitespace-nowrap">
                                            {{ $item['name'] }}
                                        </span>

                                        @if ($badgeCount > 0)
                                            <span
                                                x-show="$store.sidebar.isOpen"
                                                class="ml-auto inline-flex h-5 min-w-5 items-center justify-center rounded-full px-1.5 text-[11px] font-medium tabular-nums {{ $badgeClass($badgeColor) }}"
                                            >
                                                {{ $badgeCount > 99 ? '99+' : $badgeCount }}
                                            </span>
                                        @endif
                                    </a>
                                @endif
                            </li>
                        @endforeach
                    </ul>
                </div>
            @endforeach
        </nav>
    </div>
</aside>
