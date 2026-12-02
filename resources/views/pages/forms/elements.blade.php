@php
    $countryOptions = [
        ['value' => 'us', 'label' => 'United States', 'sub' => 'North America'],
        ['value' => 'pe', 'label' => 'Perú', 'sub' => 'América Latina'],
        ['value' => 'mx', 'label' => 'México', 'sub' => 'América Latina'],
        ['value' => 'es', 'label' => 'España', 'sub' => 'Europa'],
        ['value' => 'co', 'label' => 'Colombia', 'sub' => 'América Latina'],
    ];

    $frameworkOptions = [
        ['value' => 'vue', 'label' => 'Vue.js'],
        ['value' => 'react', 'label' => 'React'],
        ['value' => 'angular', 'label' => 'Angular'],
        ['value' => 'svelte', 'label' => 'Svelte'],
        ['value' => 'solid', 'label' => 'SolidJS'],
        ['value' => 'qwik', 'label' => 'Qwik'],
        ['value' => 'nuxt', 'label' => 'Nuxt'],
        ['value' => 'next', 'label' => 'Next.js'],
        ['value' => 'remix', 'label' => 'Remix'],
    ];

    $fruitOptions = [
        ['value' => 'apple', 'label' => 'Apple'],
        ['value' => 'banana', 'label' => 'Banana'],
        ['value' => 'cherry', 'label' => 'Cherry'],
        ['value' => 'date', 'label' => 'Date'],
        ['value' => 'elderberry', 'label' => 'Elderberry'],
        ['value' => 'graphs', 'label' => 'Graphs'],
    ];
@endphp

<x-layouts.admin title="Form Elements">
    <x-shared.page-breadcrumb pageTitle="Form Elements" />

    <div class="grid grid-cols-1 gap-6 sm:grid-cols-2">
        <div class="space-y-6">
            <x-shared.component-card title="Default Inputs">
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
                        <x-base.date-picker :value="now()->format('Y-m-d')" />
                    </div>
                    <div>
                        <x-base.label>Time Select Input</x-base.label>
                        <x-base.input type="time" />
                    </div>
                </div>
            </x-shared.component-card>

            <x-shared.component-card title="Select Inputs">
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
            </x-shared.component-card>

            <x-shared.component-card title="Select Search">
                <div class="space-y-6">
                    <div>
                        <x-base.label>Searchable Select</x-base.label>
                        <x-base.select-search :options="$frameworkOptions" placeholder="Search a framework..." />
                    </div>
                    <div>
                        <x-base.label>Searchable Select with Details</x-base.label>
                        <x-base.select-search :options="$countryOptions" selected="us" placeholder="Search a country..." />
                    </div>
                </div>
            </x-shared.component-card>

            <x-shared.component-card title="Textarea Input">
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
            </x-shared.component-card>

            <x-shared.component-card title="Inputs States">
                <div class="space-y-6">
                    <x-base.form-field label="Email" error="This is an error message.">
                        <x-base.input type="text" value="demoemail" :error="true" />
                    </x-base.form-field>

                    <x-base.form-field label="Email" hint="This is a success message.">
                        <div class="relative">
                            <x-base.input type="text" value="demoemail@gmail.com" class="!border-success-500 focus:!border-success-300 focus:!ring-success-500/10 pr-10" />
                            <x-lucide-circle-check class="absolute right-3.5 top-1/2 h-4 w-4 -translate-y-1/2 text-success-500" />
                        </div>
                    </x-base.form-field>

                    <x-base.form-field label="Email">
                        <x-base.input type="text" placeholder="info@gmail.com" disabled />
                    </x-base.form-field>
                </div>
            </x-shared.component-card>

            <x-shared.component-card title="Switches & Rating">
                <div class="space-y-5">
                    <div class="flex flex-col items-start gap-3.5">
                        <x-base.switch label="Notificaciones push" description="Recibir alertas de inventario en tiempo real" :checked="true" />
                        <x-base.switch label="Respaldo automático" description="Sincronizar cambios diariamente a medianoche" color="success" :checked="true" />
                    </div>

                    <div class="border-t border-gray-100 pt-4 dark:border-gray-800">
                        <x-base.label>Soft Pill Switch</x-base.label>
                        <div class="mt-3 flex flex-col items-start gap-4">
                            <x-base.switch variant="soft" rounded="lg" size="sm" label="Desactivado" />
                            <x-base.switch variant="soft" rounded="full" size="sm" label="Activado" :checked="true" />
                        </div>
                    </div>

                    <div class="border-t border-gray-100 pt-4 dark:border-gray-800">
                        <x-base.label>Calificación de satisfacción</x-base.label>
                        <div class="mt-2 flex flex-wrap items-center gap-6">
                            <x-base.rating :value="4" />
                            <x-base.rating :value="4" readonly />
                        </div>
                    </div>
                </div>
            </x-shared.component-card>
        </div>

        <div class="space-y-6">
            <x-shared.component-card title="Inputs Group">
                <div class="space-y-6">
                    <div>
                        <x-base.label>Email</x-base.label>
                        <div class="flex h-11 w-full items-center overflow-hidden rounded-lg border border-gray-300 bg-transparent shadow-theme-xs focus-within:border-brand-300 focus-within:ring-3 focus-within:ring-brand-500/10 dark:border-gray-700 dark:bg-gray-900">
                            <span class="inline-flex items-center px-3.5 text-gray-500 dark:text-gray-400">
                                <x-lucide-mail class="h-4 w-4" />
                            </span>
                            <input type="email" placeholder="info@gmail.com" class="h-full w-full bg-transparent pr-3 text-sm text-gray-800 outline-none placeholder:text-gray-400 dark:text-white/90" />
                        </div>
                    </div>

                    <div>
                        <x-base.label>Phone</x-base.label>
                        <x-base.input-group prefix="US">
                            <input type="tel" placeholder="+1 (555) 000-0000" class="h-full w-full bg-transparent px-3 text-sm text-gray-800 outline-none dark:text-white/90" />
                        </x-base.input-group>
                    </div>

                    <div>
                        <x-base.label>Phone</x-base.label>
                        <x-base.input-group suffix="US">
                            <input type="tel" placeholder="+1 (555) 000-0000" class="h-full w-full bg-transparent px-3 text-sm text-gray-800 outline-none dark:text-white/90" />
                        </x-base.input-group>
                    </div>

                    <div>
                        <x-base.label>URL</x-base.label>
                        <x-base.input-group prefix="http://">
                            <input type="url" placeholder="www.tailadmin.com" class="h-full w-full bg-transparent px-3 text-sm text-gray-800 outline-none dark:text-white/90" />
                        </x-base.input-group>
                    </div>

                    <div>
                        <x-base.label>Website</x-base.label>
                        <div class="flex">
                            <div class="min-w-0 flex-1">
                                <x-base.input value="www.tailadmin.com" class="!rounded-r-none" />
                            </div>
                            <x-base.copy-button value="www.tailadmin.com" label="Copy" copied-label="Copied!" class="[&>button]:!rounded-l-none [&>button]:!rounded-r-lg [&>button]:!h-11" />
                        </div>
                    </div>
                </div>
            </x-shared.component-card>

            <x-shared.component-card title="Advanced Inputs (Slider, Number, Tags, Color)">
                <div class="space-y-5">
                    <x-base.slider label="Umbral de alerta CPU" :value="75" :min="10" :max="100" :step="5" unit="%" />

                    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                        <div>
                            <x-base.label>Cantidad en stock</x-base.label>
                            <x-base.number-input :value="24" :min="0" :max="500" suffix="u." />
                        </div>
                        <div>
                            <x-base.label>Precio unitario</x-base.label>
                            <x-base.number-input :value="450" :min="0" :step="10" prefix="$" />
                        </div>
                    </div>

                    <div>
                        <x-base.label>Etiquetas del activo (Enter o coma)</x-base.label>
                        <x-base.tag-input :tags="['TI', 'Almacén A', 'Garantía']" placeholder="Agregar etiqueta..." />
                    </div>

                    <div>
                        <x-base.label>Fecha de auditoría (DatePicker con presets)</x-base.label>
                        <x-base.date-picker :value="now()->format('Y-m-d')" />
                    </div>

                    <div>
                        <x-base.label>Color de etiqueta / zona</x-base.label>
                        <x-base.color-picker value="#465FFF" />
                    </div>
                </div>
            </x-shared.component-card>

            <x-shared.component-card title="File Input">
                <div>
                    <x-base.label>Upload file</x-base.label>
                    <x-base.file-input />
                </div>
            </x-shared.component-card>

            <x-shared.component-card title="Checkboxes">
                <div class="flex flex-wrap items-center gap-8">
                    <x-base.checkbox label="Default" />
                    <x-base.checkbox label="Checked" :checked="true" />
                    <x-base.checkbox label="Disabled" :checked="true" disabled />
                </div>
            </x-shared.component-card>

            <x-shared.component-card title="OTP Input">
                <div class="space-y-6">
                    <div>
                        <x-base.label>Verification Code (6 digits)</x-base.label>
                        <x-base.otp-input :length="6" />
                    </div>
                    <div>
                        <x-base.label>PIN (4 digits)</x-base.label>
                        <x-base.otp-input :length="4" />
                    </div>
                </div>
            </x-shared.component-card>

            <x-shared.component-card title="Dropzone">
                <x-base.dropzone />
            </x-shared.component-card>
        </div>

        <div class="sm:col-span-2">
            <x-shared.component-card
                title="Rich Text Editor"
                desc="Editor enriquecido con formato, listas, alineación, enlaces y tablas editables."
            >
                <x-base.rich-editor
                    value="<h3>Resumen ejecutivo del inventario</h3><p>Editor WYSIWYG con <strong>Tiptap v3</strong>: negrita, <em>cursiva</em>, <s>tachado</s>, listas, tablas e imágenes.</p><table><thead><tr><th>Equipo</th><th>Estado</th></tr></thead><tbody><tr><td>INV-LPT-01 · Laptop ThinkPad X1 Carbon</td><td>Disponible</td></tr><tr><td>INV-SRV-01 · Servidor Dell PowerEdge R750</td><td>Asignado</td></tr></tbody></table>"
                />
            </x-shared.component-card>
        </div>
    </div>
</x-layouts.admin>
