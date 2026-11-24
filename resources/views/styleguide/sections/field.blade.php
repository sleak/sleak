            <!-- Label -->
            <div class="space-y-default">
                <x-ui.heading :level="3" size="heading-sm" id="field-label">Label</x-ui.heading>
                <div class="space-y-default">
                    <div>
                        <x-forms.label for="input-basic">Basic Label</x-forms.label>
                    </div>
                    <div>
                        <x-forms.label for="input-required">Required Label (default)</x-forms.label>
                    </div>
                    <div>
                        <x-forms.label for="input-optional" optional>Optional Label</x-forms.label>
                    </div>
                </div>
            </div>
