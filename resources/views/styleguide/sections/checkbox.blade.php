            <!-- Checkbox Sizes -->
            <div class="space-y-default">
                <x-ui.heading :level="3" size="heading-sm" id="checkbox-checkbox-sizes">Checkbox Sizes</x-ui.heading>
                <div class="space-y-default">
                    <div class="flex items-center gap-default">
                        <span class="text-sm font-medium text-secondary w-16">XS:</span>
                        <x-forms.checkbox-radio type="checkbox" size="xs" id="checkbox-xs-1" name="checkbox-xs" label="Extra small checkbox" />
                    </div>
                    <div class="flex items-center gap-default">
                        <span class="text-sm font-medium text-secondary w-16">SM:</span>
                        <x-forms.checkbox-radio type="checkbox" size="sm" id="checkbox-sm-1" name="checkbox-sm" label="Small checkbox" />
                    </div>
                    <div class="flex items-center gap-default">
                        <span class="text-sm font-medium text-secondary w-16">MD:</span>
                        <x-forms.checkbox-radio type="checkbox" id="checkbox-md-1" name="checkbox-md" label="Medium checkbox (default)" />
                    </div>
                    <div class="flex items-center gap-default">
                        <span class="text-sm font-medium text-secondary w-16">LG:</span>
                        <x-forms.checkbox-radio type="checkbox" size="lg" id="checkbox-lg-1" name="checkbox-lg" label="Large checkbox" />
                    </div>
                    <div class="flex items-center gap-default">
                        <span class="text-sm font-medium text-secondary w-16">XL:</span>
                        <x-forms.checkbox-radio type="checkbox" size="xl" id="checkbox-xl-1" name="checkbox-xl" label="Extra large checkbox" />
                    </div>
                </div>
            </div>

            <!-- Radio Sizes -->
            <div class="space-y-default">
                <x-ui.heading :level="3" size="heading-sm" id="checkbox-radio-sizes">Radio Sizes</x-ui.heading>
                <div class="space-y-default">
                    <div class="flex items-center gap-default">
                        <span class="text-sm font-medium text-secondary w-16">XS:</span>
                        <x-forms.checkbox-radio type="radio" size="xs" id="radio-xs-1" name="radio-size" label="Extra small radio" />
                    </div>
                    <div class="flex items-center gap-default">
                        <span class="text-sm font-medium text-secondary w-16">SM:</span>
                        <x-forms.checkbox-radio type="radio" size="sm" id="radio-sm-1" name="radio-size" label="Small radio" />
                    </div>
                    <div class="flex items-center gap-default">
                        <span class="text-sm font-medium text-secondary w-16">MD:</span>
                        <x-forms.checkbox-radio type="radio" id="radio-md-1" name="radio-size" label="Medium radio (default)" />
                    </div>
                    <div class="flex items-center gap-default">
                        <span class="text-sm font-medium text-secondary w-16">LG:</span>
                        <x-forms.checkbox-radio type="radio" size="lg" id="radio-lg-1" name="radio-size" label="Large radio" />
                    </div>
                    <div class="flex items-center gap-default">
                        <span class="text-sm font-medium text-secondary w-16">XL:</span>
                        <x-forms.checkbox-radio type="radio" size="xl" id="radio-xl-1" name="radio-size" label="Extra large radio" />
                    </div>
                </div>
            </div>

            <!-- Checkbox/Radio States -->
            <div class="space-y-default">
                <x-ui.heading :level="3" size="heading-sm" id="checkbox-checkbox-radio-states">Checkbox/Radio States</x-ui.heading>
                <x-organizers.grid gap="default">
                    <x-organizers.grid-column size="12" size-md="6" size-lg="4">
                        <div class="space-y-compact">
                            <x-forms.label>Default Checkbox</x-forms.label>
                            <div class="">
                                <x-forms.checkbox-radio type="checkbox" id="checkbox-default" name="checkbox-default" label="Default checkbox" />
                            </div>
                        </div>
                    </x-organizers.grid-column>
                    <x-organizers.grid-column size="12" size-md="6" size-lg="4">
                        <div class="space-y-compact">
                            <x-forms.label>Checked Checkbox</x-forms.label>
                            <div class="">
                                <x-forms.checkbox-radio type="checkbox" id="checkbox-checked" name="checkbox-checked" label="Checked checkbox" checked />
                            </div>
                        </div>
                    </x-organizers.grid-column>
                    <x-organizers.grid-column size="12" size-md="6" size-lg="4">
                        <div class="space-y-compact">
                            <x-forms.label>Error Checkbox</x-forms.label>
                            <div class="">
                                <x-forms.checkbox-radio type="checkbox" id="checkbox-error" name="checkbox-error" invalid label="Error checkbox" />
                            </div>
                        </div>
                    </x-organizers.grid-column>
                    <x-organizers.grid-column size="12" size-md="6" size-lg="4">
                        <div class="space-y-compact">
                            <x-forms.label>Disabled Checkbox</x-forms.label>
                            <div class="">
                                <x-forms.checkbox-radio type="checkbox" id="checkbox-disabled" name="checkbox-disabled" disabled label="Disabled checkbox" />
                            </div>
                        </div>
                    </x-organizers.grid-column>
                    <x-organizers.grid-column size="12" size-md="6" size-lg="4">
                        <div class="space-y-compact">
                            <x-forms.label>Default Radio</x-forms.label>
                            <div class="">
                                <x-forms.checkbox-radio type="radio" id="radio-default" name="radio-default" label="Default radio" />
                            </div>
                        </div>
                    </x-organizers.grid-column>
                    <x-organizers.grid-column size="12" size-md="6" size-lg="4">
                        <div class="space-y-compact">
                            <x-forms.label>Checked Radio</x-forms.label>
                            <div class="">
                                <x-forms.checkbox-radio type="radio" id="radio-checked" name="radio-checked" label="Checked radio" checked />
                            </div>
                        </div>
                    </x-organizers.grid-column>
                    <x-organizers.grid-column size="12" size-md="6" size-lg="4">
                        <div class="space-y-compact">
                            <x-forms.label>Error Radio</x-forms.label>
                            <div class="">
                                <x-forms.checkbox-radio type="radio" id="radio-error" name="radio-error" invalid label="Error radio" />
                            </div>
                        </div>
                    </x-organizers.grid-column>
                    <x-organizers.grid-column size="12" size-md="6" size-lg="4">
                        <div class="space-y-compact">
                            <x-forms.label>Disabled Radio</x-forms.label>
                            <div class="">
                                <x-forms.checkbox-radio type="radio" id="radio-disabled" name="radio-disabled" disabled label="Disabled radio" />
                            </div>
                        </div>
                    </x-organizers.grid-column>
                </x-organizers.grid>
            </div>
