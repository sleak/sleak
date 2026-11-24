
            <!-- Theme Colors -->
            <div class="space-y-relaxed">
                <div class="space-y-default">
                    <x-ui.heading :level="3" size="heading-sm" id="chip-theme-colors">Colors</x-ui.heading>
                    <p class="text-sm text-muted">Chips with different theme colors.</p>
                </div>

                <x-ui.heading :level="4" size="heading-sm">Solid Theme Colors</x-ui.heading>
                <div class="flex flex-wrap items-center gap-default">
                    <x-ui.chip color="primary">Primary</x-ui.chip>
                    <x-ui.chip color="secondary">Secondary</x-ui.chip>
                    <x-ui.chip color="success">Success</x-ui.chip>
                    <x-ui.chip color="warning">Warning</x-ui.chip>
                    <x-ui.chip color="danger">Danger</x-ui.chip>
                    <x-ui.chip>Neutral</x-ui.chip>
                </div>

                <x-ui.heading :level="4" size="heading-sm">Soft</x-ui.heading>
                <div class="flex flex-wrap items-center gap-default">
                    <x-ui.chip color="primary" variant="soft">Primary</x-ui.chip>
                    <x-ui.chip color="secondary" variant="soft">Secondary</x-ui.chip>
                    <x-ui.chip color="success" variant="soft">Success</x-ui.chip>
                    <x-ui.chip color="warning" variant="soft">Warning</x-ui.chip>
                    <x-ui.chip color="danger" variant="soft">Danger</x-ui.chip>
                    <x-ui.chip variant="soft">Neutral</x-ui.chip>
                </div>
            </div>

            <!-- Sizes -->
            <div class="space-y-relaxed">
                <div class="space-y-default">
                    <x-ui.heading :level="3" size="heading-sm" id="chip-sizes">Sizes</x-ui.heading>
                    <p class="text-sm text-muted">Chips in different sizes.</p>
                </div>

                <div class="space-y-default">
                    <div class="flex items-center gap-default">
                        <span class="text-sm font-medium text-secondary w-16">XS:</span>
                        <x-ui.chip size="xs" color="primary">Extra Small</x-ui.chip>
                    </div>
                    <div class="flex items-center gap-default">
                        <span class="text-sm font-medium text-secondary w-16">SM:</span>
                        <x-ui.chip size="sm" color="primary">Small</x-ui.chip>
                    </div>
                    <div class="flex items-center gap-default">
                        <span class="text-sm font-medium text-secondary w-16">MD:</span>
                        <x-ui.chip size="md" color="primary">Medium (Default)</x-ui.chip>
                    </div>
                    <div class="flex items-center gap-default">
                        <span class="text-sm font-medium text-secondary w-16">LG:</span>
                        <x-ui.chip size="lg" color="primary">Large</x-ui.chip>
                    </div>
                    <div class="flex items-center gap-default">
                        <span class="text-sm font-medium text-secondary w-16">XL:</span>
                        <x-ui.chip size="xl" color="primary">Extra Large</x-ui.chip>
                    </div>
                </div>
            </div>

            <!-- Pill Style -->
            <div class="space-y-relaxed">
                <div class="space-y-default">
                    <x-ui.heading :level="3" size="heading-sm" id="chip-pill-style">Pill Style</x-ui.heading>
                    <p class="text-sm text-muted">Chips with pill styling.</p>
                </div>

                <div class="flex flex-wrap items-center gap-default">
                    <x-ui.chip color="primary" pill>Pill chip</x-ui.chip>
                    <x-ui.chip color="secondary" pill>Secondary Pill</x-ui.chip>
                    <x-ui.chip color="success" pill>Success Pill</x-ui.chip>
                    <x-ui.chip color="warning" pill>Warning Pill</x-ui.chip>
                    <x-ui.chip color="danger" pill>Danger Pill</x-ui.chip>
                </div>
            </div>

            <!-- Equilateral -->
            <div class="space-y-relaxed">
                <div class="space-y-default">
                    <x-ui.heading :level="3" size="heading-sm" id="chip-dot-and-icon">Dot and icon</x-ui.heading>
                    <p class="text-sm text-muted">A dot or an icon uses the same color as the text. They are not combined with each other or with an equilateral chip.</p>
                </div>

                <div class="flex flex-wrap items-center gap-default">
                    <x-ui.chip color="primary" dot>Primary</x-ui.chip>
                    <x-ui.chip color="success" variant="soft" dot>Ready</x-ui.chip>

                    <x-ui.chip color="success" pill>
                        <x-slot name="icon">
                            <x-ui.icon size="xs">
                                <x-heroicon-o-check />
                            </x-ui.icon>
                        </x-slot>
                        Done
                    </x-ui.chip>

                    <x-ui.chip color="danger" variant="soft" pill>
                        <x-slot name="icon">
                            <x-ui.icon size="xs">
                                <x-heroicon-o-exclamation-triangle />
                            </x-ui.icon>
                        </x-slot>
                        Attention
                    </x-ui.chip>
                </div>
            </div>

            <div class="space-y-relaxed">
                <div class="space-y-default">
                    <x-ui.heading :level="3" size="heading-sm" id="chip-equilateral-chips">Equilateral chips</x-ui.heading>
                    <p class="text-sm text-muted">Equilateral chips keep the same width and height, for counts and status marks.</p>
                </div>

                <div class="flex flex-wrap items-center gap-default">
                    <x-ui.chip size="xs" color="primary" pill equilateral>3</x-ui.chip>
                    <x-ui.chip size="sm" color="danger" pill equilateral>12</x-ui.chip>
                    <x-ui.chip size="md" color="success" pill equilateral>5</x-ui.chip>
                    <x-ui.chip size="lg" color="warning" pill equilateral>!</x-ui.chip>
                    <x-ui.chip size="xl" color="secondary" pill equilateral>99</x-ui.chip>
                </div>
            </div>
