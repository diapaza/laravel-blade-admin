<div class="space-y-6">
    <div>
        <x-base.label>Input</x-base.label>
        <x-base.input type="text" />
    </div>
    <div>
        <x-base.label>Input with Placeholder</x-base.label>
        <x-base.input type="text" placeholder="info@gmail.com" />
    </div>
    <div>
        <x-base.label>Select Input</x-base.label>
        <x-base.select placeholder="Select Option">
            <option value="marketing">Marketing</option>
            <option value="template">Template</option>
            <option value="development">Development</option>
        </x-base.select>
    </div>
    <div>
        <x-base.label>Password Input</x-base.label>
        <x-base.password-input placeholder="Enter your password" />
    </div>
    <div>
        <x-base.label>Date Picker Input</x-base.label>
        <x-base.date-picker />
    </div>
    <div>
        <x-base.label>Time Select Input</x-base.label>
        <x-base.time-picker />
    </div>
</div>
