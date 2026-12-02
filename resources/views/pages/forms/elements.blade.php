@php
    $countryOptions = [
        ['value' => 'pe', 'label' => 'Perú', 'sub' => 'América Latina · UTC-5'],
        ['value' => 'mx', 'label' => 'México', 'sub' => 'América Latina · UTC-6'],
        ['value' => 'es', 'label' => 'España', 'sub' => 'Europa · UTC+1'],
        ['value' => 'us', 'label' => 'United States', 'sub' => 'North America · UTC-5'],
        ['value' => 'co', 'label' => 'Colombia', 'sub' => 'América Latina · UTC-5'],
    ];

    $stackOptions = [
        ['value' => 'laravel', 'label' => 'Laravel 12'],
        ['value' => 'livewire', 'label' => 'Livewire 4'],
        ['value' => 'tailwind', 'label' => 'Tailwind CSS v4'],
        ['value' => 'ts', 'label' => 'TypeScript'],
        ['value' => 'alpine', 'label' => 'Alpine.js'],
    ];
@endphp

<x-layouts.admin title="Form Elements">
    <x-shared.page-breadcrumb pageTitle="Form Elements" />

    <div class="grid grid-cols-1 gap-6 xl:grid-cols-2">
        <!-- Left Column -->
        <div class="space-y-6">
            <x-shared.component-card title="Default Inputs" desc="Text, placeholder, password toggle, date picker & native select">
                <div class="space-y-4">
                    <div>
                        <x-base.label :required="true">Input</x-base.label>
                        <x-base.input placeholder="Enter full name" />
                    </div>
                    <div>
                        <x-base.label>Input with Placeholder</x-base.label>
                        <x-base.input type="email" placeholder="info@gmail.com" />
                    </div>
                    <div>
                        <x-base.label>Select Input</x-base.label>
                        <x-base.select>
                            <option value="">Select Option</option>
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
                        <x-base.date-picker value="{{ now()->format('Y-m-d') }}" />
                    </div>
                </div>
            </x-shared.component-card>

            <x-shared.component-card title="Select & MultiSelect" desc="Selección múltiple con chips y buscador filtrado">
                <div class="space-y-4">
                    <div>
                        <x-base.label>Multiple Select Options</x-base.label>
                        <x-base.multi-select :options="$stackOptions" :selected="['laravel', 'livewire']" />
                    </div>
                    <div>
                        <x-base.label>Searchable Select</x-base.label>
                        <x-base.select-search :options="$countryOptions" selected="pe" placeholder="Buscar país..." />
                    </div>
                </div>
            </x-shared.component-card>

            <x-shared.component-card title="Textarea Input" desc="Estados por defecto, activo y deshabilitado">
                <div class="space-y-4">
                    <div>
                        <x-base.label>Description</x-base.label>
                        <x-base.textarea rows="3" placeholder="Enter a description..." />
                    </div>
                    <div>
                        <x-base.label>Disabled Textarea</x-base.label>
                        <x-base.textarea rows="2" placeholder="Read-only content" :disabled="true" />
                    </div>
                </div>
            </x-shared.component-card>

            <x-shared.component-card title="Input States" desc="Validación visual de error, éxito y deshabilitado">
                <div class="space-y-4">
                    <div>
                        <x-base.label>Error State</x-base.label>
                        <x-base.input value="invalid-email" error="Please enter a valid email address." />
                    </div>
                    <div>
                        <x-base.label>Success State</x-base.label>
                        <x-base.input value="admin@tailadmin.dev" class="border-success-500 focus:border-success-500 focus:ring-success-500/10" />
                        <p class="mt-1.5 text-xs text-success-600 dark:text-success-400">Username is available.</p>
                    </div>
                    <div>
                        <x-base.label>Disabled Input</x-base.label>
                        <x-base.input value="Disabled value" :disabled="true" />
                    </div>
                </div>
            </x-shared.component-card>

            <x-shared.component-card title="File Input & Dropzone" desc="Selector nativo y área Drag & Drop con lista de archivos">
                <div class="space-y-5">
                    <div>
                        <x-base.label>Upload File</x-base.label>
                        <x-base.file-input />
                    </div>
                    <x-base.dropzone />
                </div>
            </x-shared.component-card>
        </div>

        <!-- Right Column -->
        <div class="space-y-6">
            <x-shared.component-card title="Input Group" desc="Prefijos, sufijos, URLs y campos con acción integrada">
                <div class="space-y-4">
                    <div>
                        <x-base.label>Website URL</x-base.label>
                        <x-base.input-group prefix="https://" suffix=".com">
                            <input type="text" placeholder="tailadmin" class="h-full w-full bg-transparent px-3 text-sm text-gray-800 outline-none dark:text-white/90" />
                        </x-base.input-group>
                    </div>
                    <div>
                        <x-base.label>Phone Number</x-base.label>
                        <x-base.input-group prefix="+51">
                            <input type="tel" placeholder="987 654 321" class="h-full w-full bg-transparent px-3 text-sm text-gray-800 outline-none dark:text-white/90" />
                        </x-base.input-group>
                    </div>
                    <div>
                        <x-base.label>API Key (Copy)</x-base.label>
                        <div class="flex items-center gap-2">
                            <x-base.input value="sk_live_51N9x8K2mPq9vL0zR" readonly />
                            <x-base.copy-button value="sk_live_51N9x8K2mPq9vL0zR" label="Copiar" />
                        </div>
                    </div>
                </div>
            </x-shared.component-card>

            <x-shared.component-card title="Checkboxes & Radio Buttons">
                <div class="space-y-5">
                    <div class="flex flex-wrap items-center gap-6">
                        <x-base.checkbox label="Default" />
                        <x-base.checkbox label="Checked" :checked="true" />
                        <x-base.checkbox label="Disabled" :disabled="true" />
                    </div>
                    <x-base.divider />
                    <div class="flex flex-wrap items-center gap-6">
                        <x-base.radio name="plan" value="starter" label="Starter" :checked="true" />
                        <x-base.radio name="plan" value="pro" label="Pro Plan" />
                        <x-base.radio name="plan" value="enterprise" label="Enterprise" :disabled="true" />
                    </div>
                </div>
            </x-shared.component-card>

            <x-shared.component-card title="Toggle Switch Inputs" desc="Estilos Default y Soft con bordes redondeados">
                <div class="space-y-4">
                    <div class="flex flex-wrap items-center gap-6">
                        <x-base.switch label="Default" :checked="true" />
                        <x-base.switch label="Unchecked" />
                        <x-base.switch label="Disabled" :disabled="true" />
                    </div>
                    <x-base.divider />
                    <div class="flex flex-wrap items-center gap-6">
                        <x-base.switch label="Soft Active" variant="soft" rounded="lg" :checked="true" />
                        <x-base.switch label="Soft Inactive" variant="soft" rounded="lg" />
                    </div>
                </div>
            </x-shared.component-card>

            <x-shared.component-card title="Advanced Inputs" desc="Slider, Number stepper, Rating, Color picker, Tags & OTP">
                <div class="space-y-5">
                    <div>
                        <x-base.label>Volume / Threshold</x-base.label>
                        <x-base.slider :value="65" :min="0" :max="100" />
                    </div>
                    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                        <div>
                            <x-base.label>Quantity</x-base.label>
                            <x-base.number-input :value="4" :min="1" :max="20" />
                        </div>
                        <div>
                            <x-base.label>Brand Accent</x-base.label>
                            <x-base.color-picker value="#465fff" />
                        </div>
                    </div>
                    <div>
                        <x-base.label>Rating</x-base.label>
                        <x-base.rating :value="4" />
                    </div>
                    <div>
                        <x-base.label>Skills / Tags</x-base.label>
                        <x-base.tag-input :tags="['Laravel', 'Livewire', 'Tailwind v4', 'TypeScript']" />
                    </div>
                    <div>
                        <x-base.label>OTP Verification Code (6 digits)</x-base.label>
                        <x-base.otp-input :length="6" />
                    </div>
                </div>
            </x-shared.component-card>

            <x-shared.component-card title="Rich Text Editor (Tiptap v3)" desc="Formato enriquecido, tablas, alineación e inserción de imágenes por URL o archivo local">
                <x-base.rich-editor
                    value="<h3>Release Notes</h3><p>Editor WYSIWYG con <strong>Tiptap v3</strong>: negrita, cursiva, subrayado, encabezados, listas, tablas interactivas e imágenes.</p>"
                />
            </x-shared.component-card>
        </div>
    </div>
</x-layouts.admin>
