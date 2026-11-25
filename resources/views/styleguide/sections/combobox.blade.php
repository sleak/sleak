            <!-- Combobox -->
            <div class="space-y-default">
                <x-ui.heading :level="3" size="heading-sm" id="combobox-combobox">Combobox</x-ui.heading>
                <p class="text-sm text-muted">A combobox component that supports single and multi-select modes, with optional search functionality.</p>
                
                <!-- Basic Examples Grid -->
                <div class="space-y-default">
                    <x-ui.heading :level="4" size="preamble">Basic Examples</x-ui.heading>
                    <x-organizers.grid cols="1" cols-md="3" gap="default">
                        <x-organizers.grid-column>
                            <div class="space-y-compact">
                                <x-ui.heading :level="5" size="heading-sm">Simple Combobox</x-ui.heading>
                                <x-forms.field name="industry" label="Industry">
                                    <x-forms.combobox
                                        name="industry"
                                        placeholder="Select an industry"
                                        :options="[
                                            ['value' => 'agriculture', 'label' => 'Agriculture'],
                                            ['value' => 'construction', 'label' => 'Construction'],
                                            ['value' => 'education', 'label' => 'Education'],
                                            ['value' => 'entertainment', 'label' => 'Entertainment'],
                                            ['value' => 'finance', 'label' => 'Finance'],
                                        ]"
                                    />
                                </x-forms.field>
                            </div>
                        </x-organizers.grid-column>
                        <x-organizers.grid-column>
                            <div class="space-y-compact">
                                <x-ui.heading :level="5" size="heading-sm">Combobox with Search</x-ui.heading>
                                <x-forms.field name="car" label="Car">
                                    <x-forms.combobox
                                        name="car"
                                        placeholder="Search for a card"
                                        searchable
                                        :options="[
                                            ['value' => 'peugeot', 'label' => 'Peugeot'],
                                            ['value' => 'porsche', 'label' => 'Porsche'],
                                            ['value' => 'ram', 'label' => 'Ram'],
                                            ['value' => 'renault', 'label' => 'Renault'],
                                            ['value' => 'rolls-royce', 'label' => 'Rolls-Royce'],
                                            ['value' => 'subaru', 'label' => 'Subaru'],
                                            ['value' => 'suzuki', 'label' => 'Suzuki'],
                                            ['value' => 'tesla', 'label' => 'Tesla'],
                                            ['value' => 'toyota', 'label' => 'Toyota'],
                                            ['value' => 'volkswagen', 'label' => 'Volkswagen'],
                                            ['value' => 'volvo', 'label' => 'Volvo'],
                                        ]"
                                    />
                                </x-forms.field>
                            </div>
                        </x-organizers.grid-column>
                        <x-organizers.grid-column>
                            <div class="space-y-compact">
                                <x-ui.heading :level="5" size="heading-sm">Multi-Select Combobox</x-ui.heading>
                                <x-forms.field name="skills" label="Skills">
                                    <x-forms.combobox
                                        name="skills"
                                        placeholder="Select skills"
                                        multiple
                                        :options="[
                                            ['value' => 'html', 'label' => 'HTML'],
                                            ['value' => 'css', 'label' => 'CSS'],
                                            ['value' => 'javascript', 'label' => 'JavaScript'],
                                            ['value' => 'php', 'label' => 'PHP'],
                                            ['value' => 'python', 'label' => 'Python'],
                                            ['value' => 'react', 'label' => 'React'],
                                            ['value' => 'vue', 'label' => 'Vue.js'],
                                            ['value' => 'laravel', 'label' => 'Laravel'],
                                            ['value' => 'nodejs', 'label' => 'Node.js'],
                                            ['value' => 'mysql', 'label' => 'MySQL'],
                                        ]"
                                    />
                                </x-forms.field>
                            </div>
                        </x-organizers.grid-column>
                    </x-organizers.grid>
                </div>

                <!-- Multi-Select Combobox with Search -->
                <div class="space-y-default">
                    <x-ui.heading :level="4" size="preamble">Multi-Select Combobox with Search</x-ui.heading>
                    <p class="text-sm text-muted">Multi-select combobox with search functionality enabled.</p>
                    <div class="space-y-default max-w-md">
                        <x-forms.field name="interests" label="Interests">
                            <x-forms.combobox
                                name="interests"
                                placeholder="Search and select interests"
                                multiple
                                searchable
                                :options="[
                                    ['value' => 'photography', 'label' => 'Photography'],
                                    ['value' => 'travel', 'label' => 'Travel'],
                                    ['value' => 'cooking', 'label' => 'Cooking'],
                                    ['value' => 'reading', 'label' => 'Reading'],
                                    ['value' => 'music', 'label' => 'Music'],
                                    ['value' => 'sports', 'label' => 'Sports'],
                                    ['value' => 'gaming', 'label' => 'Gaming'],
                                    ['value' => 'hiking', 'label' => 'Hiking'],
                                    ['value' => 'art', 'label' => 'Art'],
                                    ['value' => 'dancing', 'label' => 'Dancing'],
                                    ['value' => 'yoga', 'label' => 'Yoga'],
                                    ['value' => 'writing', 'label' => 'Writing'],
                                    ['value' => 'fitness', 'label' => 'Fitness'],
                                    ['value' => 'gardening', 'label' => 'Gardening'],
                                ]"
                            />
                        </x-forms.field>
                    </div>
                </div>

                <!-- Combobox Sizes -->
                <div class="space-y-default">
                    <x-ui.heading :level="4" size="preamble">Combobox Sizes</x-ui.heading>
                    <p class="text-sm text-muted">Different size variants of the combobox component.</p>
                    <div class="space-y-default max-w-md">
                        <div class="flex items-center gap-default">
                            <span class="text-sm font-medium text-secondary w-16">XS:</span>
                            <div class="flex-1">
                                <x-forms.combobox 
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
                                <x-forms.combobox 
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
                                <x-forms.combobox 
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
                                <x-forms.combobox 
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
                                <x-forms.combobox 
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
                        <x-forms.combobox
                            name="combobox-office"
                            leading-icon="building-office"
                            placeholder="Choose an office"
                            :options="[
                                ['value' => 'stockholm', 'label' => 'Stockholm'],
                                ['value' => 'oslo', 'label' => 'Oslo'],
                            ]"
                        />
                    </div>
                </div>

                <!-- Combobox States -->
                <div class="space-y-default">
                    <x-ui.heading :level="4" size="preamble">Combobox States</x-ui.heading>
                    <p class="text-sm text-muted">Different state variants of the combobox component.</p>
                    <x-organizers.grid gap="default">
                        <x-organizers.grid-column size="12" size-md="6">
                            <div class="space-y-compact">
                                <x-forms.label for="combobox-default">Default</x-forms.label>
                                <x-forms.combobox 
                                    id="combobox-default"
                                    name="combobox-default"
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
                                <x-forms.label for="combobox-error">Error State</x-forms.label>
                                <x-forms.combobox 
                                    id="combobox-error"
                                    name="combobox-error"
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
                                <x-forms.label for="combobox-disabled">Disabled State</x-forms.label>
                                <x-forms.combobox 
                                    id="combobox-disabled"
                                    name="combobox-disabled"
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
            </div>
