<x-html-forms :form="$form" :messages="['success' => __('Thank you!', 'sleak'), 'error' => __('Yikes! Try again.', 'sleak')]">
  <x-organizers.grid gap="4">
    <x-organizers.grid-column size="12" size-md="6">
        <div class="space-y-2">
            <x-forms.label for="form-name">Name</x-forms.label>
            <x-forms.input id="form-name" input-name="your-name" placeholder="Enter your name" required  />
        </div>
    </x-organizers.grid-column>

    <x-organizers.grid-column size="12" size-md="6">
        <div class="space-y-2">
            <x-forms.label for="form-email">Email</x-forms.label>
            <x-forms.input id="form-email" input-name="email" type="email" placeholder="Enter your email" required />
        </div>
    </x-organizers.grid-column>

    <x-organizers.grid-column size="12" size-md="6">
        <div class="space-y-2">
            <x-forms.label for="form-phone" optional>Phone</x-forms.label>
            <x-forms.input id="form-phone" input-name="phone" type="tel" placeholder="Enter your phone number" />
        </div>
    </x-organizers.grid-column>

    <x-organizers.grid-column size="12" size-md="6">
        <div class="space-y-2">
            <x-forms.label for="form-company" optional>Company</x-forms.label>
            <x-forms.input id="form-company" input-name="company" placeholder="Enter your company" />
        </div>
    </x-organizers.grid-column>

    <x-organizers.grid-column size="12">
        <div class="space-y-2">
            <x-forms.label for="form-message" optional>Message</x-forms.label>
            <x-forms.textarea id="form-message" input-name="message" placeholder="Enter your message" rows="4" />
        </div>
    </x-organizers.grid-column>

    <x-organizers.grid-column size="12">
        <x-forms.checkbox-radio type="checkbox" id="form-terms" input-name="terms" label="I agree to the terms and conditions" required />
    </x-organizers.grid-column>
    
    <x-organizers.grid-column size="12">
        <div class="flex gap-3">
            <x-ui.button type="submit" name="submit" theme-color="primary">Submit Form</x-ui.button>
            <x-ui.button type="reset" theme-type="outline">Reset</x-ui.button>
        </div>
    </x-organizers.grid-column>
</x-organizers.grid>
</x-html-forms>
