<div class="space-y-6">
    <x-base.form-field label="Email" error="This is an error message.">
        <x-base.input type="text" value="demoemail" :error="true" />
    </x-base.form-field>

    <x-base.form-field label="Email" hint="This is a success message.">
        <div class="relative">
            <x-base.input type="text" value="demoemail@gmail.com" class="!border-success-500 pr-10 focus:!border-success-300 focus:!ring-success-500/10" />
            <x-lucide-circle-check class="absolute right-3.5 top-1/2 h-4 w-4 -translate-y-1/2 text-success-500" />
        </div>
    </x-base.form-field>

    <x-base.form-field label="Email">
        <x-base.input type="text" placeholder="info@gmail.com" disabled />
    </x-base.form-field>
</div>
