@props([
    'items' => [],
])

@php
    $menuId = 'context-menu-' . uniqid();
@endphp

<div
    x-data="{
        id: @js($menuId),
        open: false,
        x: 0,
        y: 0,
        show(e) {
            e.preventDefault();
            this.x = Math.min(e.clientX, window.innerWidth - 220);
            this.y = Math.min(e.clientY, window.innerHeight - 240);
            window.dispatchEvent(new CustomEvent('context-menu:open', { detail: { id: this.id } }));
            this.open = true;
        }
    }"
    @contextmenu="show($event)"
    x-on:context-menu:open.window="if ($event.detail.id !== id) open = false"
    @click.window="open = false"
    @keydown.escape.window="open = false"
    {{ $attributes }}
>
    {{ $slot }}

    <template x-teleport="body">
        <div
            x-show="open"
            x-cloak
            x-transition.opacity.duration.100ms
            :style="`left: ${x}px; top: ${y}px;`"
            class="fixed z-999999 w-52 rounded-xl border border-gray-200 bg-white p-1.5 shadow-theme-xl dark:border-gray-800 dark:bg-gray-900"
        >
            <x-base.context-menu-items :items="$items" />
        </div>
    </template>
</div>
