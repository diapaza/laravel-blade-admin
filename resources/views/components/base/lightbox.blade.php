@props([
    'images' => [],
])

<div
    x-data="{
        images: @js($images),
        activeIndex: null,
        open(i) { this.activeIndex = i; },
        close() { this.activeIndex = null; },
        prev() { this.activeIndex = (this.activeIndex - 1 + this.images.length) % this.images.length; },
        next() { this.activeIndex = (this.activeIndex + 1) % this.images.length; }
    }"
    @keydown.escape.window="close()"
    @keydown.arrow-left.window="if (activeIndex !== null) prev()"
    @keydown.arrow-right.window="if (activeIndex !== null) next()"
>
    {{ $slot }}

    <template x-teleport="body">
        <div
            x-show="activeIndex !== null"
            x-cloak
            x-transition.opacity
            class="fixed inset-0 z-999999 flex items-center justify-center bg-black/85 p-4 backdrop-blur-xs"
            @click.self="close()"
        >
            <button type="button" @click="close()" class="absolute right-5 top-5 flex h-10 w-10 items-center justify-center rounded-full bg-white/10 text-white hover:bg-white/20">
                <x-lucide-x class="h-5 w-5" />
            </button>
            <button type="button" @click="prev()" class="absolute left-5 flex h-10 w-10 items-center justify-center rounded-full bg-white/10 text-white hover:bg-white/20">
                <x-lucide-chevron-left class="h-5 w-5" />
            </button>
            <div class="max-h-[85vh] max-w-4xl text-center">
                <img
                    x-if="activeIndex !== null"
                    :src="images[activeIndex]?.src"
                    :alt="images[activeIndex]?.alt || ''"
                    class="max-h-[78vh] rounded-xl object-contain shadow-2xl"
                />
                <p class="mt-3 text-sm text-white/80" x-text="images[activeIndex]?.caption || images[activeIndex]?.alt || ''"></p>
            </div>
            <button type="button" @click="next()" class="absolute right-5 flex h-10 w-10 items-center justify-center rounded-full bg-white/10 text-white hover:bg-white/20">
                <x-lucide-chevron-right class="h-5 w-5" />
            </button>
        </div>
    </template>
</div>
