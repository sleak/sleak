            <!-- Select -->
            <div class="space-y-default">
                <x-ui.heading :level="3" size="heading-sm" id="select-select">Select</x-ui.heading>
                <p class="text-sm text-muted">A regular HTML select component styled like the combobox, with a chevron-down icon on the right.</p>

                <!-- Select Sizes -->
                <div class="space-y-default">
                    <x-ui.heading :level="4" size="preamble">Select Sizes</x-ui.heading>
                    <p class="text-sm text-muted">Different size variants of the select component.</p>
                    <div class="space-y-default max-w-md">
                        <div class="flex items-center gap-default">
                            <span class="text-sm font-medium text-secondary w-16">XS:</span>
                            <div class="flex-1">
                                <x-forms.select
                                    size="xs"
                                    placeholder="Extra small"
                                    :options="[
                                        ['value' => 'option1', 'label' => 'Option 1'],
                                        ['value' => 'option2', 'label' => 'Option 2'],
                                    ]"
                                />
                            </div>
                        </div>
                        <div class="flex items-center gap-default">
                            <span class="text-sm font-medium text-secondary w-16">SM:</span>
                            <div class="flex-1">
                                <x-forms.select
                                    size="sm"
                                    placeholder="Small"
                                    :options="[
                                        ['value' => 'option1', 'label' => 'Option 1'],
                                        ['value' => 'option2', 'label' => 'Option 2'],
                                    ]"
                                />
                            </div>
                        </div>
                        <div class="flex items-center gap-default">
                            <span class="text-sm font-medium text-secondary w-16">MD:</span>
                            <div class="flex-1">
                                <x-forms.select
                                    size="md"
                                    placeholder="Medium (default)"
                                    :options="[
                                        ['value' => 'option1', 'label' => 'Option 1'],
                                        ['value' => 'option2', 'label' => 'Option 2'],
                                    ]"
                                />
                            </div>
                        </div>
                        <div class="flex items-center gap-default">
                            <span class="text-sm font-medium text-secondary w-16">LG:</span>
                            <div class="flex-1">
                                <x-forms.select
                                    size="lg"
                                    placeholder="Large"
                                    :options="[
                                        ['value' => 'option1', 'label' => 'Option 1'],
                                        ['value' => 'option2', 'label' => 'Option 2'],
                                    ]"
                                />
                            </div>
                        </div>
                        <div class="flex items-center gap-default">
                            <span class="text-sm font-medium text-secondary w-16">XL:</span>
                            <div class="flex-1">
                                <x-forms.select
                                    size="xl"
                                    placeholder="Extra large"
                                    :options="[
                                        ['value' => 'option1', 'label' => 'Option 1'],
                                        ['value' => 'option2', 'label' => 'Option 2'],
                                    ]"
                                />
                            </div>
                        </div>
                    </div>
                </div>

                <div class="space-y-default">
                    <x-ui.heading :level="4" size="preamble">With icon</x-ui.heading>
                    <div class="max-w-md">
                        <x-forms.select
                            name="select-country"
                            leading-icon="globe-alt"
                            placeholder="Choose a country"
                            :options="[
                                ['value' => 'se', 'label' => 'Sweden'],
                                ['value' => 'no', 'label' => 'Norway'],
                            ]"
                        />
                    </div>
                </div>

                <!-- Select States -->
                <div class="space-y-default">
                    <x-ui.heading :level="4" size="preamble">Select States</x-ui.heading>
                    <p class="text-sm text-muted">Different state variants of the select component.</p>
                    <x-organizers.grid gap="default">
                        <x-organizers.grid-column size="12" size-md="6">
                            <div class="space-y-compact">
                                <x-forms.label for="select-default">Default</x-forms.label>
                                <x-forms.select
                                    id="select-default"
                                    name="select-default"
                                    placeholder="Default state"
                                    :options="[
                                        ['value' => 'option1', 'label' => 'Option 1'],
                                        ['value' => 'option2', 'label' => 'Option 2'],
                                    ]"
                                />
                            </div>
                        </x-organizers.grid-column>
                        <x-organizers.grid-column size="12" size-md="6">
                            <div class="space-y-compact">
                                <x-forms.label for="select-error">Error State</x-forms.label>
                                <x-forms.select
                                    id="select-error"
                                    name="select-error"
                                    invalid
                                    placeholder="Error state"
                                    :options="[
                                        ['value' => 'option1', 'label' => 'Option 1'],
                                        ['value' => 'option2', 'label' => 'Option 2'],
                                    ]"
                                />
                            </div>
                        </x-organizers.grid-column>
                        <x-organizers.grid-column size="12" size-md="6">
                            <div class="space-y-compact">
                                <x-forms.label for="select-disabled">Disabled State</x-forms.label>
                                <x-forms.select
                                    id="select-disabled"
                                    name="select-disabled"
                                    disabled
                                    placeholder="Disabled state"
                                    :options="[
                                        ['value' => 'option1', 'label' => 'Option 1'],
                                        ['value' => 'option2', 'label' => 'Option 2'],
                                    ]"
                                />
                            </div>
                        </x-organizers.grid-column>
                    </x-organizers.grid>
                </div>

                <!-- Multiple Selection -->
                <div class="space-y-default">
                    <x-ui.heading :level="4" size="preamble">Multiple Selection</x-ui.heading>
                    <p class="text-sm text-muted">Select component with multiple selection enabled.</p>
                    <div class="space-y-default max-w-md">
                        <x-forms.field name="languages" label="Languages">
                            <x-forms.select
                                name="languages"
                                placeholder="Select languages"
                                multiple
                                :options="[
                                    ['value' => 'en', 'label' => 'English'],
                                    ['value' => 'es', 'label' => 'Spanish'],
                                    ['value' => 'fr', 'label' => 'French'],
                                    ['value' => 'de', 'label' => 'German'],
                                    ['value' => 'it', 'label' => 'Italian'],
                                    ['value' => 'pt', 'label' => 'Portuguese'],
                                ]"
                            />
                        </x-forms.field>
                    </div>
                </div>
            </div>
