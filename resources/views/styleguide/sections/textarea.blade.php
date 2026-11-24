            <!-- Textarea Sizes -->
            <div class="space-y-default">
                <x-ui.heading :level="3" size="heading-sm" id="textarea-textarea-sizes">Textarea Sizes</x-ui.heading>
                <div class="space-y-default">
                    <div class="flex items-start gap-default">
                        <span class="text-sm font-medium text-secondary w-16 pt-3">XS:</span>
                        <div class="flex-1 max-w-md">
                            <x-forms.textarea size="xs" placeholder="Extra small textarea" rows="2" />
                        </div>
                    </div>
                    <div class="flex items-start gap-default">
                        <span class="text-sm font-medium text-secondary w-16 pt-3">SM:</span>
                        <div class="flex-1 max-w-md">
                            <x-forms.textarea size="sm" placeholder="Small textarea" rows="2" />
                        </div>
                    </div>
                    <div class="flex items-start gap-default">
                        <span class="text-sm font-medium text-secondary w-16 pt-3">MD:</span>
                        <div class="flex-1 max-w-md">
                            <x-forms.textarea placeholder="Medium textarea (default)" rows="3" />
                        </div>
                    </div>
                    <div class="flex items-start gap-default">
                        <span class="text-sm font-medium text-secondary w-16 pt-3">LG:</span>
                        <div class="flex-1 max-w-md">
                            <x-forms.textarea size="lg" placeholder="Large textarea" rows="3" />
                        </div>
                    </div>
                    <div class="flex items-start gap-default">
                        <span class="text-sm font-medium text-secondary w-16 pt-3">XL:</span>
                        <div class="flex-1 max-w-md">
                            <x-forms.textarea size="xl" placeholder="Extra large textarea" rows="3" />
                        </div>
                    </div>
                </div>
            </div>

            <!-- Textarea States -->
            <div class="space-y-default">
                <x-ui.heading :level="3" size="heading-sm" id="textarea-textarea-states">Textarea States</x-ui.heading>
                <x-organizers.grid gap="default">
                    <x-organizers.grid-column size="12" size-md="6">
                        <div class="space-y-compact">
                            <x-forms.label for="textarea-default">Default</x-forms.label>
                            <x-forms.textarea id="textarea-default" name="textarea-default" placeholder="Default textarea state" />
                        </div>
                    </x-organizers.grid-column>
                    <x-organizers.grid-column size="12" size-md="6">
                        <div class="space-y-compact">
                            <x-forms.label for="textarea-error">Error State</x-forms.label>
                            <x-forms.textarea id="textarea-error" name="textarea-error" invalid placeholder="Error textarea" />
                        </div>
                    </x-organizers.grid-column>
                    <x-organizers.grid-column size="12" size-md="6">
                        <div class="space-y-compact">
                            <x-forms.label for="textarea-disabled">Disabled State</x-forms.label>
                            <x-forms.textarea id="textarea-disabled" name="textarea-disabled" disabled value="Disabled content" />
                        </div>
                    </x-organizers.grid-column>
                </x-organizers.grid>
            </div>
