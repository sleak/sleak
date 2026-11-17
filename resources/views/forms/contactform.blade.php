<x-html-forms :form="$form" :messages="['success' => __('Thank you!', 'sleak'), 'error' => __('Yikes! Try again.', 'sleak')]">
  <x-organizers.grid gap="default">
    <x-organizers.grid-column size="12" size-md="6">
        <div class="space-y-compact">
            <x-forms.label for="form-name">{!! __('Name', 'sleak') !!}</x-forms.label>
            <x-forms.input id="form-name" input-name="your-name" :placeholder="__('Enter your name', 'sleak')" required  />
        </div>
    </x-organizers.grid-column>

    <x-organizers.grid-column size="12" size-md="6">
        <div class="space-y-compact">
            <x-forms.label for="form-email">{!! __('Email', 'sleak') !!}</x-forms.label>
            <x-forms.input id="form-email" input-name="email" type="email" :placeholder="__('Enter your email', 'sleak')" required />
        </div>
    </x-organizers.grid-column>

    <x-organizers.grid-column size="12" size-md="6">
        <div class="space-y-compact">
            <x-forms.label for="form-phone" optional>{!! __('Phone', 'sleak') !!}</x-forms.label>
            <x-forms.input id="form-phone" input-name="phone" type="tel" :placeholder="__('Enter your phone number', 'sleak')" />
        </div>
    </x-organizers.grid-column>

    <x-organizers.grid-column size="12" size-md="6">
        <div class="space-y-compact">
            <x-forms.label for="form-company" optional>{!! __('Company', 'sleak') !!}</x-forms.label>
            <x-forms.input id="form-company" input-name="company" :placeholder="__('Enter your company', 'sleak')" optional />
        </div>
    </x-organizers.grid-column>

    <x-organizers.grid-column size="12">
        <div class="space-y-compact">
            <x-forms.label for="form-message" optional>{!! __('Message', 'sleak') !!}</x-forms.label>
            <x-forms.textarea id="form-message" input-name="message" :placeholder="__('Enter your message', 'sleak')" rows="4" />
        </div>
    </x-organizers.grid-column>

    <x-organizers.grid-column size="12">
        <x-forms.checkbox-radio type="checkbox" id="form-terms" input-name="terms" :label="__('I agree to the terms and conditions', 'sleak')" required />
    </x-organizers.grid-column>
    
    <x-organizers.grid-column size="12">
        <div class="flex gap-default">
            <x-ui.button type="submit" name="submit" theme-color="primary">{!! __('Submit Form', 'sleak') !!}</x-ui.button>
        </div>
    </x-organizers.grid-column>
</x-organizers.grid>
</x-html-forms>
