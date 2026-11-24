            <!-- Switch -->
            <div class="space-y-default">
                <x-ui.heading :level="3" size="heading-sm" id="switch-switch">Switch</x-ui.heading>
                <p class="text-sm text-muted">Hold the switch. The thumb stretches, then springs across when you let go.</p>
                <div class="flex flex-wrap gap-default">
                    <x-forms.switch-control name="switch-neutral" label="Neutral" />
                    <x-forms.switch-control name="switch-primary" label="Primary" color="primary" checked />
                    <x-forms.switch-control name="switch-secondary" label="Secondary" color="secondary" />
                    <x-forms.switch-control name="switch-success" label="Success" color="success" checked />
                    <x-forms.switch-control name="switch-warning" label="Warning" color="warning" />
                    <x-forms.switch-control name="switch-danger" label="Danger" color="danger" />
                    <x-forms.switch-control name="switch-disabled" label="Disabled" disabled />
                </div>
                <x-forms.field name="switch-field" label="Notifications">
                    <x-forms.switch-control name="switch-field" label="Email me" color="primary" />
                </x-forms.field>
            </div>
