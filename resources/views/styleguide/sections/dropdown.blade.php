            @php
                $primaryMenu = [
                    [
                        'label' => 'Main',
                        'items' => [
                            ['label' => 'Dashboard', 'icon' => 'heroicon-o-home', 'link' => ['href' => '#']],
                            ['label' => 'Projects', 'icon' => 'heroicon-o-folder', 'link' => ['href' => '#']],
                            ['label' => 'Calendar', 'icon' => 'heroicon-o-calendar-days', 'link' => ['href' => '#']],
                        ],
                    ],
                    [
                        'label' => 'Teams',
                        'items' => [
                            ['label' => 'Design', 'icon' => 'heroicon-o-square-3-stack-3d', 'link' => ['href' => '#']],
                            ['label' => 'Sales', 'icon' => 'heroicon-o-user', 'link' => ['href' => '#']],
                        ],
                    ],
                    [
                        'items' => [
                            ['label' => 'Help Center', 'icon' => 'heroicon-o-information-circle', 'link' => ['href' => '#']],
                        ],
                    ],
                ];

                $compactMenu = [
                    [
                        'items' => [
                            ['label' => 'Profile', 'icon' => 'heroicon-o-user-circle', 'link' => ['href' => '#']],
                            ['label' => 'Settings', 'icon' => 'heroicon-o-cog-6-tooth', 'link' => ['href' => '#']],
                            ['label' => 'Sign out', 'icon' => 'heroicon-o-arrow-right-on-rectangle', 'link' => ['href' => '#']],
                        ],
                    ],
                ];
            @endphp

            <div class="space-y-relaxed">

                <div class="grid gap-relaxed sm:grid-cols-2 lg:grid-cols-3">
                    <div class="space-y-default">
                        <x-ui.heading :level="3" size="heading-sm" id="dropdown-default-alignment">Default Alignment</x-ui.heading>
                        <p class="text-sm text-muted">Trigger uses combobox styling and menu items come from the <code class="bg-subtle px-1 py-0.5 rounded-subtle">menuItems</code> array.</p>

                        <x-ui.dropdown :menu-items="$primaryMenu" trigger-label="Actions Menu" />
                    </div>

                    <div class="space-y-default">
                        <x-ui.heading :level="3" size="heading-sm" id="dropdown-centered-menu">Centered Menu</x-ui.heading>
                        <p class="text-sm text-muted">Use the <code class="bg-subtle px-1 py-0.5 rounded-subtle">align</code> prop to center the dropdown beneath its trigger.</p>

                        <x-ui.dropdown :menu-items="$compactMenu" align="center" trigger-label="Aligned Center" />
                    </div>

                    <div class="space-y-default">
                        <x-ui.heading :level="3" size="heading-sm" id="dropdown-right-alignment">Right Alignment</x-ui.heading>
                        <p class="text-sm text-muted">Pass <code class="bg-subtle px-1 py-0.5 rounded-subtle">align="end"</code> when the dropdown should match the right edge of the trigger.</p>

                        <x-ui.dropdown :menu-items="$compactMenu" align="end" trigger-label="Aligned End" />
                    </div>
                </div>

                <div class="space-y-default">
                    <x-ui.heading :level="3" size="heading-sm" id="dropdown-clean-trigger-no-border">Clean Trigger (No Border)</x-ui.heading>
                    <p class="text-sm text-muted">Set <code class="bg-subtle px-1 py-0.5 rounded-subtle">show-border-padding="false"</code> to remove the border and padding from the default trigger button.</p>

                    <x-ui.dropdown :menu-items="$compactMenu" :show-border-padding="false" trigger-label="Account Menu" />
                </div>

                <div class="space-y-default">
                    <x-ui.heading :level="3" size="heading-sm" id="dropdown-custom-trigger-amp-slot-content">Custom Trigger &amp; Slot Content</x-ui.heading>
                    <p class="text-sm text-muted">Disable the trigger border/padding to wrap the dropdown around buttons and use the default slot to supply fully custom markup.</p>

                    <x-ui.dropdown :menu-items="$compactMenu" :show-border-padding="false">
                        <x-slot name="trigger">
                            <x-ui.button color="primary" variant="outline" size="sm" x-on:click="toggle()" x-on:keydown.enter.prevent="openWithKeyboard()" x-on:keydown.space.prevent="openWithKeyboard()">
                                <span>New Item</span>
                                <x-heroicon-o-chevron-down class="size-4 ml-2" />
                            </x-ui.button>
                        </x-slot>

                        <div class="flex flex-col gap-subtle py-1.5" role="menu">
                            <div class="px-4 py-2 text-sm text-muted">Use the slot to add additional sections, toggles, or descriptive content.</div>
                            <div class="flex items-center justify-between gap-default px-4 py-2">
                                <span class="text-sm font-medium text-primary">Dark Mode</span>
                                <x-forms.checkbox-radio type="checkbox" size="sm" id="dropdown-darkmode" name="dropdown-darkmode" />
                            </div>
                        </div>
                    </x-ui.dropdown>
                </div>
            </div>
