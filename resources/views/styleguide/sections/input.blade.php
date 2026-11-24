            <!-- Input Sizes -->
            <div class="space-y-default">
                <x-ui.heading :level="3" size="heading-sm" id="input-input-sizes">Input Sizes</x-ui.heading>
                <div class="space-y-default">
                    <div class="flex items-center gap-default">
                        <span class="text-sm font-medium text-secondary w-16">XS:</span>
                        <div class="flex-1 max-w-md">
                            <x-forms.input size="xs" placeholder="Extra small input" />
                        </div>
                    </div>
                    <div class="flex items-center gap-default">
                        <span class="text-sm font-medium text-secondary w-16">SM:</span>
                        <div class="flex-1 max-w-md">
                            <x-forms.input size="sm" placeholder="Small input" />
                        </div>
                    </div>
                    <div class="flex items-center gap-default">
                        <span class="text-sm font-medium text-secondary w-16">MD:</span>
                        <div class="flex-1 max-w-md">
                            <x-forms.input placeholder="Medium input (default)" />
                        </div>
                    </div>
                    <div class="flex items-center gap-default">
                        <span class="text-sm font-medium text-secondary w-16">LG:</span>
                        <div class="flex-1 max-w-md">
                            <x-forms.input size="lg" placeholder="Large input" />
                        </div>
                    </div>
                    <div class="flex items-center gap-default">
                        <span class="text-sm font-medium text-secondary w-16">XL:</span>
                        <div class="flex-1 max-w-md">
                            <x-forms.input size="xl" placeholder="Extra large input" />
                        </div>
                    </div>
                </div>
            </div>

            <!-- Input States -->
            <div class="space-y-default">
                <x-ui.heading :level="3" size="heading-sm" id="input-input-states">Input States</x-ui.heading>
                <x-organizers.grid gap="default">
                    <x-organizers.grid-column size="12" size-md="6">
                        <div class="space-y-compact">
                            <x-forms.label for="input-default">Default</x-forms.label>
                            <x-forms.input id="input-default" name="input-default" placeholder="Default input state" />
                        </div>
                    </x-organizers.grid-column>
                    <x-organizers.grid-column size="12" size-md="6">
                        <div class="space-y-compact">
                            <x-forms.field name="input-error" label="Error State" error="Please provide a valid value">
                                <x-forms.input name="input-error" invalid placeholder="Error input" />
                            </x-forms.field>
                        </div>
                    </x-organizers.grid-column>
                    <x-organizers.grid-column size="12" size-md="6">
                        <div class="space-y-compact">
                            <x-forms.label for="input-disabled">Disabled State</x-forms.label>
                            <x-forms.input id="input-disabled" name="input-disabled" disabled placeholder="Disabled input" value="Disabled value" />
                        </div>
                    </x-organizers.grid-column>
                </x-organizers.grid>
            </div>

            <!-- Input with Icons -->
            <div class="space-y-default">
                <x-ui.heading :level="3" size="heading-sm" id="input-input-with-icons">Input with Icons</x-ui.heading>
                <p class="text-sm text-muted">Inputs can have leading and trailing icons using heroicons.</p>
                <x-organizers.grid cols="1" cols-md="2" cols-lg="3" gap="default">
                    <x-organizers.grid-column>
                        <div class="space-y-compact">
                            <x-forms.label for="input-search">Search Input</x-forms.label>
                            <x-forms.input 
                                id="input-search" 
                                name="search" 
                                type="search" 
                                placeholder="Search" 
                                leading-icon="magnifying-glass"
                            />
                        </div>
                    </x-organizers.grid-column>
                    <x-organizers.grid-column>
                        <div class="space-y-compact">
                            <x-forms.label for="input-email-icon">Email Input</x-forms.label>
                            <x-forms.input 
                                id="input-email-icon" 
                                name="email-icon" 
                                type="email" 
                                placeholder="Enter your email" 
                                leading-icon="envelope"
                            />
                        </div>
                    </x-organizers.grid-column>
                    <x-organizers.grid-column>
                        <div class="space-y-compact">
                            <x-forms.label for="input-calendar">Date Input</x-forms.label>
                            <x-forms.input 
                                id="input-calendar" 
                                name="date" 
                                type="date" 
                                leading-icon="calendar"
                            />
                        </div>
                    </x-organizers.grid-column>
                </x-organizers.grid>
            </div>

            <!-- Password Fields -->
            <div class="space-y-default">
                <x-ui.heading :level="3" size="heading-sm" id="input-password-fields">Password Fields</x-ui.heading>
                <p class="text-sm text-muted">Password inputs automatically include a visibility toggle button. Click the eye icon to show/hide the password.</p>
                <div class="space-y-default max-w-md">
                    <div class="space-y-compact">
                        <x-forms.label for="input-password">Password</x-forms.label>
                        <x-forms.input 
                            id="input-password" 
                            name="password"
                            type="password" 
                            placeholder="Enter your password"
                            autocomplete="current-password"
                            leading-icon="key"
                        />
                    </div>
                </div>
            </div>

            <!-- Input Masks -->
            <div class="space-y-default">
                <x-ui.heading :level="3" size="heading-sm" id="input-input-masks">Input Masks</x-ui.heading>
                <p class="text-sm text-muted">Input masks use Alpine.js mask plugin to format input values as the user types. Works with any input type.</p>
                <x-organizers.grid cols="1" cols-md="2" cols-lg="3" gap="default">
                    <x-organizers.grid-column>
                        <div class="space-y-compact">
                            <x-forms.label for="input-phone-mask">Phone Number</x-forms.label>
                            <x-forms.input 
                                id="input-phone-mask" 
                                name="phone-mask" 
                                type="tel" 
                                placeholder="(999) 999-9999"
                                mask="(999) 999-9999"
                                autocomplete="tel-national"
                            />
                            <p class="text-xs text-muted">Mask: (999) 999-9999</p>
                        </div>
                    </x-organizers.grid-column>
                    <x-organizers.grid-column>
                        <div class="space-y-compact">
                            <x-forms.label for="input-date-mask">Date</x-forms.label>
                            <x-forms.input 
                                id="input-date-mask" 
                                name="date-mask" 
                                type="text" 
                                placeholder="MM/DD/YYYY"
                                mask="99/99/9999"
                            />
                            <p class="text-xs text-muted">Mask: 99/99/9999</p>
                        </div>
                    </x-organizers.grid-column>
                    <x-organizers.grid-column>
                        <div class="space-y-compact">
                            <x-forms.label for="input-credit-card">Credit Card</x-forms.label>
                            <x-forms.input 
                                id="input-credit-card" 
                                name="credit-card" 
                                type="text" 
                                placeholder="9999 9999 9999 9999"
                                mask="9999 9999 9999 9999"
                            />
                            <p class="text-xs text-muted">Mask: 9999 9999 9999 9999</p>
                        </div>
                    </x-organizers.grid-column>
                    <x-organizers.grid-column>
                        <div class="space-y-compact">
                            <x-forms.label for="input-zip-code">ZIP Code</x-forms.label>
                            <x-forms.input 
                                id="input-zip-code" 
                                name="zip-code" 
                                type="text" 
                                placeholder="999 99"
                                mask="999 99"
                            />
                            <p class="text-xs text-muted">Mask: 999 99</p>
                        </div>
                    </x-organizers.grid-column>
                    <x-organizers.grid-column>
                        <div class="space-y-compact">
                            <x-forms.label for="input-time">Time</x-forms.label>
                            <x-forms.input 
                                id="input-time" 
                                name="time" 
                                type="text" 
                                placeholder="99:99"
                                mask="99:99"
                            />
                            <p class="text-xs text-muted">Mask: 99:99</p>
                        </div>
                    </x-organizers.grid-column>
                </x-organizers.grid>
            </div>
