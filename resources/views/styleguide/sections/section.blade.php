
            <!-- Theme Colors -->
            <div class="space-y-default">
                <x-ui.heading :level="3" size="heading-sm" id="section-theme-colors">Theme Colors</x-ui.heading>
                <div class="space-y-relaxed">
                    <div class="space-y-compact">
                        <x-ui.heading :level="4" size="heading-sm">Primary</x-ui.heading>
                        <x-organizers.section theme-color="primary" size="md">
                            <x-organizers.container size="content">
                                <div class="border-2 border-dashed border-brand-info rounded-large p-8 text-center">
                                    <p class="text-secondary">Section with primary theme color</p>
                                </div>
                            </x-organizers.container>
                        </x-organizers.section>
                    </div>

                    <div class="space-y-compact">
                        <x-ui.heading :level="4" size="heading-sm">Secondary</x-ui.heading>
                        <x-organizers.section theme-color="secondary" size="md">
                            <x-organizers.container size="content">
                                <div class="border-2 border-dashed border-brand-info rounded-large p-8 text-center">
                                    <p class="text-secondary">Section with secondary theme color</p>
                                </div>
                            </x-organizers.container>
                        </x-organizers.section>
                    </div>

                    <div class="space-y-compact">
                        <x-ui.heading :level="4" size="heading-sm">Dark</x-ui.heading>
                        <x-organizers.section theme-color="dark-gray" class="dark" size="md">
                            <x-organizers.container size="content">
                                <div class="border-2 border-dashed border-brand-info rounded-large p-8 text-center">
                                    <p class="text-secondary">Section with dark theme color</p>
                                </div>
                            </x-organizers.container>
                        </x-organizers.section>
                    </div>

                    <div class="space-y-compact">
                        <x-ui.heading :level="4" size="heading-sm">Gray</x-ui.heading>
                        <x-organizers.section theme-color="gray" size="md">
                            <x-organizers.container size="content">
                                <div class="border-2 border-dashed border-brand-info rounded-large p-8 text-center">
                                    <p class="text-secondary">Section with light theme color</p>
                                </div>
                            </x-organizers.container>
                        </x-organizers.section>
                    </div>
                </div>
            </div>

            <!-- Sizes -->
            <div class="space-y-default">
                <x-ui.heading :level="3" size="heading-sm" id="section-sizes-padding">Sizes (Padding)</x-ui.heading>
                <div class="space-y-relaxed">
                    <div class="space-y-compact">
                        <x-ui.heading :level="4" size="heading-sm">XS (Extra Small)</x-ui.heading>
                        <x-organizers.section size="xs" theme-color="gray">
                            <x-organizers.container size="content">
                                <div class="border-2 border-dashed border-brand-info rounded-large p-4 text-center">
                                    <p class="text-sm text-secondary">Extra small padding (py-4)</p>
                                </div>
                            </x-organizers.container>
                        </x-organizers.section>
                    </div>

                    <div class="space-y-compact">
                        <x-ui.heading :level="4" size="heading-sm">SM (Small)</x-ui.heading>
                        <x-organizers.section size="sm" theme-color="gray">
                            <x-organizers.container size="content">
                                <div class="border-2 border-dashed border-brand-info rounded-large p-4 text-center">
                                    <p class="text-sm text-secondary">Small padding (py-6)</p>
                                </div>
                            </x-organizers.container>
                        </x-organizers.section>
                    </div>

                    <div class="space-y-compact">
                        <x-ui.heading :level="4" size="heading-sm">MD (Medium) - Default</x-ui.heading>
                        <x-organizers.section size="md" theme-color="gray">
                            <x-organizers.container size="content">
                                <div class="border-2 border-dashed border-brand-info rounded-large p-4 text-center">
                                    <p class="text-sm text-secondary">Medium padding (py-8)</p>
                                </div>
                            </x-organizers.container>
                        </x-organizers.section>
                    </div>

                    <div class="space-y-compact">
                        <x-ui.heading :level="4" size="heading-sm">LG (Large)</x-ui.heading>
                        <x-organizers.section size="lg" theme-color="gray">
                            <x-organizers.container size="content">
                                <div class="border-2 border-dashed border-brand-info rounded-large p-4 text-center">
                                    <p class="text-sm text-secondary">Large padding (py-12)</p>
                                </div>
                            </x-organizers.container>
                        </x-organizers.section>
                    </div>

                    <div class="space-y-compact">
                        <x-ui.heading :level="4" size="heading-sm">XL (Extra Large)</x-ui.heading>
                        <x-organizers.section size="xl" theme-color="gray">
                            <x-organizers.container size="content">
                                <div class="border-2 border-dashed border-brand-info rounded-large p-4 text-center">
                                    <p class="text-sm text-secondary">Extra large padding (py-16)</p>
                                </div>
                            </x-organizers.container>
                        </x-organizers.section>
                    </div>

                    <div class="space-y-compact">
                        <x-ui.heading :level="4" size="heading-sm">2XL</x-ui.heading>
                        <x-organizers.section size="2xl" theme-color="gray">
                            <x-organizers.container size="content">
                                <div class="border-2 border-dashed border-brand-info rounded-large p-4 text-center">
                                    <p class="text-sm text-secondary">2XL padding (py-20)</p>
                                </div>
                            </x-organizers.container>
                        </x-organizers.section>
                    </div>
                </div>
            </div>

            <!-- Background Images -->
            <div class="space-y-default">
                <x-ui.heading :level="3" size="heading-sm" id="section-background-images">Background Images</x-ui.heading>
                <div class="space-y-relaxed">
                    <div class="space-y-compact">
                        <x-ui.heading :level="4" size="heading-sm">With Background Image (Cover)</x-ui.heading>
                        <x-organizers.section background-image="https://picsum.photos/1920/800" size="2xl" class="dark" overlay>
                            <x-organizers.container size="content">
                                <div class="border-2 border-dashed border-border-strong rounded-large p-8 text-center relative z-20">
                                    <p class="text-primary font-semibold">Section with background image and overlay</p>
                                </div>
                            </x-organizers.container>
                        </x-organizers.section>
                    </div>

                    <div class="space-y-compact">
                        <x-ui.heading :level="4" size="heading-sm">With Background Image (No Overlay)</x-ui.heading>
                        <x-organizers.section background-image="https://picsum.photos/1920/600?random=2" size="2xl" class="dark">
                            <x-organizers.container size="content">
                                <div class="border-2 border-dashed border-border-strong rounded-large p-8 text-center">
                                    <p class="text-primary font-semibold">Section with background image (no overlay)</p>
                                </div>
                            </x-organizers.container>
                        </x-organizers.section>
                    </div>
                </div>
            </div>
