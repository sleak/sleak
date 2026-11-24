            <x-ui.heading :level="3" size="heading-sm" id="container-sizes-max-width">Sizes (Max Width)</x-ui.heading>

        <!-- Sizes -->
        <div class="space-y-default">
            <div class="space-y-large">
                <div class="space-y-compact">
                    <x-organizers.container size="prose">
                        <div class="px-6 py-12 text-center border-2 border-dashed border-border-strong rounded-large">
                            <p class="text-sm text-secondary">Prose container</p>
                        </div>
                    </x-organizers.container>
                </div>

                <div class="space-y-compact">
                    <x-organizers.container size="content">
                        <div class="px-6 py-12 text-center border-2 border-dashed border-border-strong rounded-large">
                            <p class="text-sm text-secondary">Content container</p>
                        </div>
                    </x-organizers.container>
                </div>

                <div class="space-y-compact">
                    <x-organizers.container size="page">
                        <div class="px-6 py-12 text-center border-2 border-dashed border-border-strong rounded-large">
                            <p class="text-sm text-secondary">Page container</p>
                        </div>
                    </x-organizers.container>
                </div>

                <div class="space-y-compact">
                    <x-organizers.container size="wide">
                        <div class="px-6 py-12 text-center border-2 border-dashed border-border-strong rounded-large">
                            <p class="text-sm text-secondary">Wide container</p>
                        </div>
                    </x-organizers.container>
                </div>

                <div class="space-y-compact">
                    <x-organizers.container fluid>
                        <div class="px-6 py-12 text-center border-2 border-dashed border-border-strong rounded-large">
                            <p class="text-sm text-secondary">Fluid container (full width with padding)</p>
                        </div>
                    </x-organizers.container>
                </div>
            </div>
        </div>

        <!-- Text Alignment -->
        <x-organizers.container size="content">
            <x-ui.heading :level="3" size="heading-sm" id="container-text-alignment">Text Alignment</x-ui.heading>
            <div class="space-y-relaxed">
                <div class="space-y-compact">
                    <x-ui.heading :level="4" size="heading-sm">Left</x-ui.heading>
                    
                    <x-organizers.container size="content" text-align="left" class="border-2 border-dashed border-border-strong rounded-large">
                        <div class="py-6">
                            <p class="text-sm text-secondary">Container with left-aligned text</p>
                        </div>
                    </x-organizers.container>
                </div>

                <div class="space-y-compact">
                    <x-ui.heading :level="4" size="heading-sm">Center</x-ui.heading>
                    
                    <x-organizers.container size="content" text-align="center" class="border-2 border-dashed border-border-strong rounded-large">
                        <div class="py-6">
                            <p class="text-sm text-secondary">Container with center-aligned text</p>
                        </div>
                    </x-organizers.container>
                </div>

                <div class="space-y-compact">
                    <x-ui.heading :level="4" size="heading-sm">Right</x-ui.heading>
                    
                    <x-organizers.container size="content" text-align="right" class="border-2 border-dashed border-border-strong rounded-large">
                        <div class="py-6">
                            <p class="text-sm text-secondary">Container with right-aligned text</p>
                        </div>
                    </x-organizers.container>
                </div>

                <div class="space-y-compact">
                    <x-ui.heading :level="4" size="heading-sm">Justify</x-ui.heading>
                    
                    <x-organizers.container size="content" text-align="justify" class="border-2 border-dashed border-border-strong rounded-large">
                        <div class="py-6">
                            <p class="text-sm text-secondary">Container with justified text. This is a longer paragraph to demonstrate how justified text alignment works within the container component. The text will be spread evenly across the width of the container.</p>
                        </div>
                    </x-organizers.container>
                </div>
            </div>
        </x-organizers.container>

        <!-- Vertical Spacing -->
        <x-organizers.container size="content">
            <x-ui.heading :level="3" size="heading-sm" id="container-vertical-spacing">Vertical Spacing</x-ui.heading>
            <div class="space-y-relaxed">
                <div class="space-y-compact">
                    <x-ui.heading :level="4" size="heading-sm">No Vertical Spacing</x-ui.heading>
                    <x-organizers.container size="content" no-vertical-spacing class="border-2 border-dashed border-border-strong rounded-large">
                        <div class="border-2 border-dashed border-brand-info rounded-large p-4">
                            <p class="text-sm text-secondary">First item</p>
                        </div>
                        <div class="border-2 border-dashed border-brand-info rounded-large p-4">
                            <p class="text-sm text-secondary">Second item (no spacing)</p>
                        </div>
                        <div class="border-2 border-dashed border-brand-info rounded-large p-4">
                            <p class="text-sm text-secondary">Third item</p>
                        </div>
                    </x-organizers.container>
                </div>

                <div class="space-y-compact">
                    <x-ui.heading :level="4" size="heading-sm">Compact</x-ui.heading>
                    <x-organizers.container size="content" vertical-spacing="compact" class="border-2 border-dashed border-border-strong rounded-large">
                        <div class="border-2 border-dashed border-brand-info rounded-large p-4">
                            <p class="text-sm text-secondary">First item</p>
                        </div>
                        <div class="border-2 border-dashed border-brand-info rounded-large p-4">
                            <p class="text-sm text-secondary">Second item (space-y-compact)</p>
                        </div>
                        <div class="border-2 border-dashed border-brand-info rounded-large p-4">
                            <p class="text-sm text-secondary">Third item</p>
                        </div>
                    </x-organizers.container>
                </div>

                <div class="space-y-compact">
                    <x-ui.heading :level="4" size="heading-sm">Default</x-ui.heading>
                    <x-organizers.container size="content" vertical-spacing="default" class="border-2 border-dashed border-border-strong rounded-large">
                        <div class="border-2 border-dashed border-brand-info rounded-large p-4">
                            <p class="text-sm text-secondary">First item</p>
                        </div>
                        <div class="border-2 border-dashed border-brand-info rounded-large p-4">
                            <p class="text-sm text-secondary">Second item (space-y-default)</p>
                        </div>
                        <div class="border-2 border-dashed border-brand-info rounded-large p-4">
                            <p class="text-sm text-secondary">Third item</p>
                        </div>
                    </x-organizers.container>
                </div>

                <div class="space-y-compact">
                    <x-ui.heading :level="4" size="heading-sm">Relaxed</x-ui.heading>
                    <x-organizers.container size="content" vertical-spacing="relaxed" class="border-2 border-dashed border-border-strong rounded-large">
                        <div class="border-2 border-dashed border-brand-info rounded-large p-4">
                            <p class="text-sm text-secondary">First item</p>
                        </div>
                        <div class="border-2 border-dashed border-brand-info rounded-large p-4">
                            <p class="text-sm text-secondary">Second item (space-y-relaxed, default)</p>
                        </div>
                        <div class="border-2 border-dashed border-brand-info rounded-large p-4">
                            <p class="text-sm text-secondary">Third item</p>
                        </div>
                    </x-organizers.container>
                </div>
            </div>
        </x-organizers.container>

        <!-- Flexbox Alignment -->
        <x-organizers.container size="content">
            <x-ui.heading :level="3" size="heading-sm" id="container-flexbox-alignment">Flexbox Alignment</x-ui.heading>
            <p class="text-sm text-muted">Note: Container justify/align props require adding <code class="bg-subtle px-1 py-0.5 rounded-subtle">flex</code> class manually.</p>
            <div class="space-y-relaxed">
                <div class="space-y-compact">
                    <x-ui.heading :level="4" size="heading-sm">Justify: Start</x-ui.heading>
                    <x-organizers.container size="content" justify="start" vertical-spacing="none" class="border-2 border-dashed border-border-strong rounded-large">
                        <div class="border-2 border-dashed border-brand-info rounded-large p-4">
                            <p class="text-sm text-secondary">Item 1</p>
                        </div>
                        <div class="border-2 border-dashed border-brand-info rounded-large p-4">
                            <p class="text-sm text-secondary">Item 2</p>
                        </div>
                    </x-organizers.container>
                </div>

                <div class="space-y-compact">
                    <x-ui.heading :level="4" size="heading-sm">Justify: Center</x-ui.heading>
                    <x-organizers.container size="content" justify="center" vertical-spacing="none" class="border-2 border-dashed border-border-strong rounded-large">
                        <div class="border-2 border-dashed border-brand-info rounded-large p-4">
                            <p class="text-sm text-secondary">Item 1</p>
                        </div>
                        <div class="border-2 border-dashed border-brand-info rounded-large p-4">
                            <p class="text-sm text-secondary">Item 2</p>
                        </div>
                    </x-organizers.container>
                </div>

                <div class="space-y-compact">
                    <x-ui.heading :level="4" size="heading-sm">Justify: End</x-ui.heading>
                    <x-organizers.container size="content" justify="end" vertical-spacing="none" class="border-2 border-dashed border-border-strong rounded-large">
                        <div class="border-2 border-dashed border-brand-info rounded-large p-4">
                            <p class="text-sm text-secondary">Item 1</p>
                        </div>
                        <div class="border-2 border-dashed border-brand-info rounded-large p-4">
                            <p class="text-sm text-secondary">Item 2</p>
                        </div>
                    </x-organizers.container>
                </div>

                <div class="space-y-compact">
                    <x-ui.heading :level="4" size="heading-sm">Justify: Between</x-ui.heading>
                    <x-organizers.container size="content" justify="between" vertical-spacing="none" class="border-2 border-dashed border-border-strong rounded-large">
                        <div class="border-2 border-dashed border-brand-info rounded-large p-4">
                            <p class="text-sm text-secondary">Item 1</p>
                        </div>
                        <div class="border-2 border-dashed border-brand-info rounded-large p-4">
                            <p class="text-sm text-secondary">Item 2</p>
                        </div>
                    </x-organizers.container>
                </div>
            </div>
        </x-organizers.container>
