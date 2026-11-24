<x-html-forms :form="$form" :messages="['success' => __('Thank you!', 'sleak'), 'error' => __('Yikes! Try again.', 'sleak')]">
  <x-organizers.grid gap="default">
    <x-organizers.grid-column size="12" size-md="6">
        <x-forms.field name="your-name" :label="__('Name', 'sleak')" required>
            <x-forms.input type="text" name="your-name" :placeholder="__('Enter your name', 'sleak')" required />
        </x-forms.field>
    </x-organizers.grid-column>

    <x-organizers.grid-column size="12" size-md="6">
        <x-forms.field name="email" :label="__('Email', 'sleak')" required>
            <x-forms.input type="email" name="email" :placeholder="__('Enter your email', 'sleak')" required />
        </x-forms.field>
    </x-organizers.grid-column>

    <x-organizers.grid-column size="12" size-md="6">
        <x-forms.field name="phone" :label="__('Phone', 'sleak')" optional>
            <x-forms.input type="tel" name="phone" :placeholder="__('Enter your phone number', 'sleak')" />
        </x-forms.field>
    </x-organizers.grid-column>

    <x-organizers.grid-column size="12" size-md="6">
        <x-forms.field name="company" :label="__('Company', 'sleak')" optional>
            <x-forms.input name="company" :placeholder="__('Enter your company', 'sleak')" />
        </x-forms.field>
    </x-organizers.grid-column>

    <x-organizers.grid-column size="12">
        <x-forms.field name="message" :label="__('Message', 'sleak')" optional>
            <x-forms.textarea name="message" :placeholder="__('Enter your message', 'sleak')" rows="4" />
        </x-forms.field>
    </x-organizers.grid-column>

    <x-organizers.grid-column size="12">
        <x-forms.field name="terms">
            <x-forms.checkbox-radio type="checkbox" name="terms" :label="__('I agree to the terms and conditions', 'sleak')" required />
        </x-forms.field>
    </x-organizers.grid-column>

    <x-organizers.grid-column size="12">
        <div class="flex gap-default">
            <x-ui.button type="submit" name="submit" color="primary">{{ __('Submit Form', 'sleak') }}</x-ui.button>
        </div>
    </x-organizers.grid-column>
</x-organizers.grid>
</x-html-forms>
