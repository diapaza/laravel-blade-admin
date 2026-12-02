<x-layouts.admin title="Form Elements">
    <x-shared.page-breadcrumb pageTitle="Form Elements" />

    <div class="grid grid-cols-1 gap-6 xl:grid-cols-2">
        <x-shared.component-card title="Default Inputs" desc="Base inputs, password toggle, select and textarea">
            <div class="space-y-4">
                <div>
                    <x-base.label :required="true">Full Name</x-base.label>
                    <x-base.input placeholder="e.g. Elena Vasquez" />
                </div>
                <div>
                    <x-base.label>Password</x-base.label>
                    <x-base.password-input placeholder="Enter secret password" />
                </div>
                <div>
                    <x-base.label>Department</x-base.label>
                    <x-base.select>
                        <option value="">Select department</option>
                        <option value="eng">Engineering</option>
                        <option value="design">Design</option>
                        <option value="ops">Operations</option>
                    </x-base.select>
                </div>
                <div>
                    <x-base.label>Notes</x-base.label>
                    <x-base.textarea rows="3" placeholder="Write a brief note..." />
                </div>
            </div>
        </x-shared.component-card>

        <x-shared.component-card title="Interactive Controls" desc="Switches, checkboxes, sliders, numbers, rating & color picker">
            <div class="space-y-5">
                <div class="flex flex-wrap items-center gap-6">
                    <x-base.checkbox label="Subscribe to updates" :checked="true" />
                    <x-base.switch label="Default Switch" :checked="true" />
                    <x-base.switch label="Soft Switch" variant="soft" rounded="lg" :checked="true" />
                </div>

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
                        <x-base.label>Date</x-base.label>
                        <x-base.date-picker value="{{ now()->format('Y-m-d') }}" />
                    </div>
                </div>

                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                    <div>
                        <x-base.label>Rating</x-base.label>
                        <x-base.rating :value="4" />
                    </div>
                    <div>
                        <x-base.label>Brand Accent</x-base.label>
                        <x-base.color-picker value="#465fff" />
                    </div>
                </div>
            </div>
        </x-shared.component-card>

        <x-shared.component-card title="Tags & OTP Input" desc="Chip tags and verification code inputs">
            <div class="space-y-5">
                <div>
                    <x-base.label>Skills / Tags</x-base.label>
                    <x-base.tag-input :tags="['Laravel', 'Livewire', 'Tailwind v4', 'TypeScript']" />
                </div>
                <div>
                    <x-base.label>One-Time Verification Code (6 digits)</x-base.label>
                    <x-base.otp-input :length="6" />
                </div>
            </div>
        </x-shared.component-card>

        <x-shared.component-card title="Rich Text Editor (Tiptap v3)" desc="WYSIWYG editor with formatting, tables, alignment & image upload/URL">
            <x-base.rich-editor
                value="<h3>Release Notes</h3><p>Welcome to the <strong>Laravel Blade + Livewire</strong> rich text editor powered by <em>Tiptap v3</em>. Insert tables, links, or images right from the toolbar.</p>"
            />
        </x-shared.component-card>
    </div>
</x-layouts.admin>
