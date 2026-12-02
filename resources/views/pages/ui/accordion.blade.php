<x-layouts.admin title="Accordion">
    <x-shared.page-breadcrumb pageTitle="Accordion" />

    <x-shared.component-card title="FAQ Accordion" desc="Expandable disclosure sections">
        <div class="space-y-3">
            <x-base.accordion title="Why Blade + Livewire + TypeScript?" :open="true">
                Server-rendered HTML keeps the initial payload tiny while Livewire handles reactive state and TypeScript powers rich client widgets like Tiptap, Konva, and ApexCharts.
            </x-base.accordion>
            <x-base.accordion title="How is dark mode synchronized?">
                An inline script in the layout prevents FOUC, while the Alpine <code>$store.theme</code> store updates <code>localStorage</code> and syncs across <code>wire:navigate</code> transitions.
            </x-base.accordion>
            <x-base.accordion title="Can I reuse Base components inside Livewire views?">
                Yes! All <code>&lt;x-base.*&gt;</code> and <code>&lt;x-shared.*&gt;</code> components forward attributes seamlessly, including <code>wire:model</code> and <code>wire:click</code>.
            </x-base.accordion>
        </div>
    </x-shared.component-card>
</x-layouts.admin>
