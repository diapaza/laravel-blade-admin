<div class="space-y-6">
    <div>
        <x-base.label>Description</x-base.label>
        <x-base.textarea rows="6" placeholder="Enter a description..." />
    </div>
    <div>
        <x-base.label>Description (disabled)</x-base.label>
        <x-base.textarea rows="6" placeholder="Enter a description..." disabled>This textarea is disabled</x-base.textarea>
    </div>
    <div>
        <x-base.label>Description (error)</x-base.label>
        <x-base.textarea rows="6" placeholder="Enter a description..." class="!border-error-500 focus:!border-error-300 focus:!ring-error-500/10" />
        <p class="mt-1.5 text-theme-xs text-error-500">Please enter a message in the textarea.</p>
    </div>
</div>
