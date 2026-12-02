<x-layouts.admin title="Form Elements">
    <x-shared.page-breadcrumb pageTitle="Form Elements" />

    <div class="grid grid-cols-1 gap-6 sm:grid-cols-2">
        <div class="space-y-6">
            <x-shared.component-card title="Default Inputs">
                <x-demos.forms.default-inputs />
            </x-shared.component-card>

            <x-shared.component-card title="Select Inputs">
                <x-demos.forms.select-inputs />
            </x-shared.component-card>

            <x-shared.component-card title="Select Search">
                <x-demos.forms.select-search />
            </x-shared.component-card>

            <x-shared.component-card title="Textarea Input">
                <x-demos.forms.textarea-input />
            </x-shared.component-card>

            <x-shared.component-card title="Inputs States">
                <x-demos.forms.input-states />
            </x-shared.component-card>

            <x-shared.component-card title="Switches & Rating">
                <x-demos.forms.switches-rating />
            </x-shared.component-card>
        </div>

        <div class="space-y-6">
            <x-shared.component-card title="Inputs Group">
                <x-demos.forms.input-group />
            </x-shared.component-card>

            <x-shared.component-card title="Advanced Inputs (Slider, Number, Tags, Color)">
                <x-demos.forms.advanced-inputs />
            </x-shared.component-card>

            <x-shared.component-card title="File Input">
                <x-demos.forms.file-input />
            </x-shared.component-card>

            <x-shared.component-card title="Checkboxes">
                <x-demos.forms.checkboxes />
            </x-shared.component-card>

            <x-shared.component-card title="OTP Input">
                <x-demos.forms.otp-input />
            </x-shared.component-card>

            <x-shared.component-card title="Dropzone">
                <x-demos.forms.dropzone />
            </x-shared.component-card>
        </div>

        <div class="sm:col-span-2">
            <x-shared.component-card
                title="Rich Text Editor"
                desc="Editor enriquecido con formato, listas, alineación, enlaces y tablas editables."
            >
                <x-demos.forms.rich-editor />
            </x-shared.component-card>
        </div>
    </div>
</x-layouts.admin>
