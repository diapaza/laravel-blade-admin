@php
    $fruitOptions = [
        ['value' => 'apple', 'label' => 'Apple'],
        ['value' => 'banana', 'label' => 'Banana'],
        ['value' => 'cherry', 'label' => 'Cherry'],
        ['value' => 'date', 'label' => 'Date'],
        ['value' => 'elderberry', 'label' => 'Elderberry'],
        ['value' => 'graphs', 'label' => 'Graphs'],
    ];
@endphp

<div class="space-y-6">
    <div>
        <x-base.label>Select Input</x-base.label>
        <x-base.select placeholder="Select Option">
            <option value="marketing">Marketing</option>
            <option value="template">Template</option>
            <option value="development">Development</option>
        </x-base.select>
    </div>
    <div>
        <x-base.label>Multiple Select Input</x-base.label>
        <x-base.multi-select :options="$fruitOptions" placeholder="Select items..." />
    </div>
</div>
