            
            <!-- Theme Colors -->
            <div class="space-y-default">
                <x-ui.heading :level="3" size="heading-sm" id="button-theme-colors">Colors</x-ui.heading>
                <x-organizers.grid cols="1" cols-md="2" cols-lg="3" gap="large">
                    <div class="space-y-compact">
                        <x-ui.heading :level="4" size="heading-sm">Primary</x-ui.heading>
                        <div class="flex gap-default">
                            <x-ui.button color="primary" :link="['href' => 'https://www.google.com', 'target' => '_blank']">Primary</x-ui.button>
                            <x-ui.button color="primary" variant="outline">Primary</x-ui.button>
                        </div>
                    </div>
                    <div class="space-y-compact">
                        <x-ui.heading :level="4" size="heading-sm">Secondary</x-ui.heading>
                        <div class="flex gap-default">
                            <x-ui.button color="secondary">Secondary</x-ui.button>
                            <x-ui.button color="secondary" variant="outline">Secondary</x-ui.button>
                        </div>
                    </div>
                    <div class="space-y-compact">
                        <x-ui.heading :level="4" size="heading-sm">Success</x-ui.heading>
                        <div class="flex gap-default">
                            <x-ui.button color="success">Success</x-ui.button>
                            <x-ui.button color="success" variant="outline">Success</x-ui.button>
                        </div>
                    </div>
                    <div class="space-y-compact">
                        <x-ui.heading :level="4" size="heading-sm">Danger</x-ui.heading>
                        <div class="flex gap-default">
                            <x-ui.button color="danger">Danger</x-ui.button>
                            <x-ui.button color="danger" variant="outline">Danger</x-ui.button>
                        </div>
                    </div>
                    <div class="space-y-compact">
                        <x-ui.heading :level="4" size="heading-sm">Warning</x-ui.heading>
                        <div class="flex gap-default">
                            <x-ui.button color="warning">Warning</x-ui.button>
                            <x-ui.button color="warning" variant="outline">Warning</x-ui.button>
                        </div>
                    </div>
                    <div class="space-y-compact">
                        <x-ui.heading :level="4" size="heading-sm">Neutral</x-ui.heading>
                        <div class="flex gap-default">
                            <x-ui.button>Neutral</x-ui.button>
                            <x-ui.button variant="outline">Neutral</x-ui.button>
                        </div>
                    </div>
                </x-organizers.grid>
            </div>

            <!-- Sizes -->
            <div class="space-y-default">
                <x-ui.heading :level="3" size="heading-sm" id="button-sizes">Sizes</x-ui.heading>
                <div class="space-y-default">
                    <div class="flex items-center gap-default">
                        <span class="text-sm font-medium text-secondary w-16">XS:</span>
                        <x-ui.button size="xs" color="primary">Extra Small</x-ui.button>
                    </div>
                    <div class="flex items-center gap-default">
                        <span class="text-sm font-medium text-secondary w-16">SM:</span>
                        <x-ui.button size="sm" color="primary">Small</x-ui.button>
                    </div>
                    <div class="flex items-center gap-default">
                        <span class="text-sm font-medium text-secondary w-16">MD:</span>
                        <x-ui.button color="primary">Medium (Default)</x-ui.button>
                    </div>
                    <div class="flex items-center gap-default">
                        <span class="text-sm font-medium text-secondary w-16">LG:</span>
                        <x-ui.button size="lg" color="primary">Large</x-ui.button>
                    </div>
                    <div class="flex items-center gap-default">
                        <span class="text-sm font-medium text-secondary w-16">XL:</span>
                        <x-ui.button size="xl" color="primary">Extra Large</x-ui.button>
                    </div>
                </div>
            </div>

            <!-- Pill Style -->
            <div class="space-y-default">
                <x-ui.heading :level="3" size="heading-sm" id="button-pill-style">Pill Style</x-ui.heading>
                <div class="flex gap-default">
                    <x-ui.button color="primary" pill>Pill Button</x-ui.button>
                    <x-ui.button color="primary" variant="outline" pill>Pill Outline</x-ui.button>
                    <x-ui.button color="success" pill>Success Pill</x-ui.button>
                    <x-ui.button color="danger" variant="outline" pill>Danger Pill</x-ui.button>
                </div>
            </div>

            <!-- With Arrow -->
            <div class="space-y-default">
                <x-ui.heading :level="3" size="heading-sm" id="button-with-arrow">With Arrow</x-ui.heading>
                <div class="flex gap-default">
                    <x-ui.button color="primary" arrow>
                        Get Started
                    </x-ui.button>

                    <x-ui.button color="primary" variant="outline" arrow>
                        Learn More
                    </x-ui.button>
                </div>
            </div>

            <!-- With Icon Slot -->
            <div class="space-y-default">
                <x-ui.heading :level="3" size="heading-sm" id="button-with-icon-slot">With Icon Slot</x-ui.heading>
                <div class="flex gap-default">
                    <x-ui.button color="primary">
                        <x-slot name="icon">
                            <x-ui.icon size="sm">
                                <x-heroicon-o-heart />
                            </x-ui.icon>
                        </x-slot>

                        <span>Like</span>
                    </x-ui.button>

                    <x-ui.button color="primary" variant="outline">
                        <x-slot name="icon">
                            <x-ui.icon size="sm">   
                                <x-heroicon-o-star />
                            </x-ui.icon>
                        </x-slot>

                        <span>Favorite</span>
                    </x-ui.button>

                    <x-ui.button color="primary" class="gap-x-compact" arrow>
                        <x-slot name="icon">
                            <x-ui.icon size="sm">
                                <x-heroicon-o-home/>
                            </x-ui.icon>
                        </x-slot>

                        <span>Like</span>
                    </x-ui.button>
                </div>
            </div>

            <!-- Link Buttons -->
            <div class="space-y-default">
                <x-ui.heading :level="3" size="heading-sm" id="button-link-buttons">Link Buttons</x-ui.heading>
                <div class="flex gap-default">
                    <x-ui.button color="primary" :link="['href' => 'https://example.com']">Link Button</x-ui.button>
                    <x-ui.button color="primary" variant="outline" :link="['href' => 'https://example.com', 'target' => '_blank']">External Link</x-ui.button>
                </div>
            </div>

            <!-- Button Types -->
            <div class="space-y-default">
                <x-ui.heading :level="3" size="heading-sm" id="button-button-types">Button Types</x-ui.heading>
                <div class="flex gap-default">
                    <x-ui.button type="button" color="primary">Button Type</x-ui.button>
                    <x-ui.button type="submit" color="success">Submit Type</x-ui.button>
                    <x-ui.button type="reset" color="secondary">Reset Type</x-ui.button>
                </div>
            </div>
