
            <div class="space-y-relaxed">
                <div class="space-y-default">
                    <x-ui.heading :level="3" size="heading-sm" id="tabs-default">Default</x-ui.heading>
                    <p class="text-sm text-muted">Tabs with primary theme color. First tab selected by default.</p>

                    @set($styleguideTabs, [
                       ['id' => 'home', 'label' => 'Home'],
                        ['id' => 'profile', 'label' => 'Profile'],
                        ['id' => 'settings', 'label' => 'Settings'],
                    ])

                    <x-organizers.tabs :tabs="$styleguideTabs" theme-color="primary">
                        <x-organizers.tab-item id="home">
                            <h4 class="text-lg font-bold">Welcome to your dashboard</h4>
                            <p class="text-sm leading-relaxed text-secondary">
                                The Home tab serves as the primary landing page, providing an overview and quick access to the most essential features and information. It typically includes a welcome message, a summary of recent activity, and shortcuts to frequently used functions.
                            </p>
                        </x-organizers.tab-item>

                        <x-organizers.tab-item id="profile">
                            <h4 class="text-lg font-bold">Manage your account</h4>
                            <p class="text-sm leading-relaxed text-secondary">
                                The Profile tab allows you to view and manage your personal information and account settings. Here you can update contact details, change your password, and upload a profile picture.
                            </p>
                        </x-organizers.tab-item>

                        <x-organizers.tab-item id="settings">
                            <h4 class="text-lg font-bold">Manage your application</h4>
                            <p class="text-sm leading-relaxed text-secondary">
                                The Settings tab provides access to configuration options, enabling you to customize your experience. It includes notification settings, privacy options, and application themes.
                            </p>
                        </x-organizers.tab-item>
                    </x-organizers.tabs>
                </div>

                <div class="space-y-default">
                    <x-ui.heading :level="3" size="heading-sm" id="tabs-theme-colors">Theme Colors</x-ui.heading>
                    <p class="text-sm text-muted">Tabs support theme colors: primary, secondary, success, warning, danger, gray.</p>

                    <div class="grid gap-relaxed sm:grid-cols-2 lg:grid-cols-3">
                        <div>
                            <x-organizers.tabs :tabs="$styleguideTabs" theme-color="primary">
                                <x-organizers.tab-item id="home">
                                    <p class="text-sm text-secondary">Home content.</p>
                                </x-organizers.tab-item>
                                <x-organizers.tab-item id="profile">
                                    <p class="text-sm text-secondary">Profile content.</p>
                                </x-organizers.tab-item>
                                <x-organizers.tab-item id="settings">
                                    <p class="text-sm text-secondary">Settings content.</p>
                                </x-organizers.tab-item>
                            </x-organizers.tabs>
                        </div>

                        <div>
                            <x-organizers.tabs :tabs="$styleguideTabs" theme-color="success">
                                <x-organizers.tab-item id="home">
                                    <p class="text-sm text-secondary">Home content.</p>
                                </x-organizers.tab-item>
                                <x-organizers.tab-item id="profile">
                                    <p class="text-sm text-secondary">Profile content.</p>
                                </x-organizers.tab-item>
                                <x-organizers.tab-item id="settings">
                                    <p class="text-sm text-secondary">Settings content.</p>
                                </x-organizers.tab-item>
                            </x-organizers.tabs>
                        </div>

                        <div>
                            <x-organizers.tabs :tabs="$styleguideTabs" theme-color="warning">
                                <x-organizers.tab-item id="home">
                                    <p class="text-sm text-secondary">Home content.</p>
                                </x-organizers.tab-item>
                                <x-organizers.tab-item id="profile">
                                    <p class="text-sm text-secondary">Profile content.</p>
                                </x-organizers.tab-item>
                                <x-organizers.tab-item id="settings">
                                    <p class="text-sm text-secondary">Settings content.</p>
                                </x-organizers.tab-item>
                            </x-organizers.tabs>
                        </div>
                    </div>
                </div>

                <div class="space-y-default">
                    <x-ui.heading :level="3" size="heading-sm" id="tabs-with-icons">With Icons</x-ui.heading>
                    <p class="text-sm text-muted">Add an <code class="bg-subtle px-1 py-0.5 rounded-subtle">icon</code> key to each tab in the config. Use Font Awesome icon names (e.g. <code class="bg-subtle px-1 py-0.5 rounded-subtle">far-home</code>, <code class="bg-subtle px-1 py-0.5 rounded-subtle">far-user</code>).</p>

                    @set($styleguideTabsWithIcons, [
                        ['id' => 'home', 'label' => 'Home', 'icon' => 'heroicon-o-home'],
                        ['id' => 'profile', 'label' => 'Profile', 'icon' => 'heroicon-o-user'],
                        ['id' => 'settings', 'label' => 'Settings', 'icon' => 'heroicon-o-cog-6-tooth'],
                    ])

                    <x-organizers.tabs :tabs="$styleguideTabsWithIcons" theme-color="primary">
                        <x-organizers.tab-item id="home">
                            <p class="text-sm text-secondary">Home tab with home icon.</p>
                        </x-organizers.tab-item>
                        <x-organizers.tab-item id="profile">
                            <p class="text-sm text-secondary">Profile tab with user icon.</p>
                        </x-organizers.tab-item>
                        <x-organizers.tab-item id="settings">
                            <p class="text-sm text-secondary">Settings tab with gear icon.</p>
                        </x-organizers.tab-item>
                    </x-organizers.tabs>
                </div>

                <div class="space-y-default">
                    <x-ui.heading :level="3" size="heading-sm" id="tabs-many">Many tabs</x-ui.heading>
                    <p class="text-sm text-muted">The tab list is as wide as its tabs. When they do not fit, it scrolls sideways and fades the edge with hidden tabs. A selected tab scrolls into view.</p>

                    @set($styleguideManyTabs, [
                        ['id' => 'overview', 'label' => 'Overview'],
                        ['id' => 'activity', 'label' => 'Activity'],
                        ['id' => 'settings', 'label' => 'Settings'],
                        ['id' => 'members', 'label' => 'Members'],
                        ['id' => 'billing', 'label' => 'Billing'],
                        ['id' => 'integrations', 'label' => 'Integrations'],
                        ['id' => 'notifications', 'label' => 'Notifications'],
                        ['id' => 'security', 'label' => 'Security'],
                    ])

                    <x-organizers.tabs :tabs="$styleguideManyTabs" theme-color="gray">
                        <x-organizers.tab-item id="overview">
                            <p class="text-sm text-secondary">Overview content.</p>
                        </x-organizers.tab-item>
                        <x-organizers.tab-item id="activity">
                            <p class="text-sm text-secondary">Activity content.</p>
                        </x-organizers.tab-item>
                        <x-organizers.tab-item id="settings">
                            <p class="text-sm text-secondary">Settings content.</p>
                        </x-organizers.tab-item>
                        <x-organizers.tab-item id="members">
                            <p class="text-sm text-secondary">Members content.</p>
                        </x-organizers.tab-item>
                        <x-organizers.tab-item id="billing">
                            <p class="text-sm text-secondary">Billing content.</p>
                        </x-organizers.tab-item>
                        <x-organizers.tab-item id="integrations">
                            <p class="text-sm text-secondary">Integrations content.</p>
                        </x-organizers.tab-item>
                        <x-organizers.tab-item id="notifications">
                            <p class="text-sm text-secondary">Notifications content.</p>
                        </x-organizers.tab-item>
                        <x-organizers.tab-item id="security">
                            <p class="text-sm text-secondary">Security content.</p>
                        </x-organizers.tab-item>
                    </x-organizers.tabs>
                </div>

                <div class="space-y-default">
                    <x-ui.heading :level="3" size="heading-sm" id="tabs-track">Track</x-ui.heading>
                    <p class="text-sm text-muted"><code class="bg-subtle px-1 py-0.5 rounded-subtle">track="page"</code> gives a white track, for use on a grey surface. Only the track changes: a colored pill keeps its color, and the gray pill turns grey so it stays visible.</p>

                    <div class="grid gap-relaxed sm:grid-cols-2 lg:grid-cols-3">
                        <div>
                            <x-organizers.tabs :tabs="$styleguideTabs" theme-color="gray">
                                <x-organizers.tab-item id="home">
                                    <p class="text-sm text-secondary">Home content.</p>
                                </x-organizers.tab-item>
                                <x-organizers.tab-item id="profile">
                                    <p class="text-sm text-secondary">Profile content.</p>
                                </x-organizers.tab-item>
                                <x-organizers.tab-item id="settings">
                                    <p class="text-sm text-secondary">Settings content.</p>
                                </x-organizers.tab-item>
                            </x-organizers.tabs>
                        </div>

                        <div class="rounded-large bg-subtle p-default">
                            <x-organizers.tabs :tabs="$styleguideTabs" theme-color="gray" track="page">
                                <x-organizers.tab-item id="home">
                                    <p class="text-sm text-secondary">Home content.</p>
                                </x-organizers.tab-item>
                                <x-organizers.tab-item id="profile">
                                    <p class="text-sm text-secondary">Profile content.</p>
                                </x-organizers.tab-item>
                                <x-organizers.tab-item id="settings">
                                    <p class="text-sm text-secondary">Settings content.</p>
                                </x-organizers.tab-item>
                            </x-organizers.tabs>
                        </div>

                        <div class="rounded-large bg-subtle p-default">
                            <x-organizers.tabs :tabs="$styleguideTabs" theme-color="primary" track="page">
                                <x-organizers.tab-item id="home">
                                    <p class="text-sm text-secondary">Home content.</p>
                                </x-organizers.tab-item>
                                <x-organizers.tab-item id="profile">
                                    <p class="text-sm text-secondary">Profile content.</p>
                                </x-organizers.tab-item>
                                <x-organizers.tab-item id="settings">
                                    <p class="text-sm text-secondary">Settings content.</p>
                                </x-organizers.tab-item>
                            </x-organizers.tabs>
                        </div>
                    </div>
                </div>

                <div class="space-y-default">
                    <x-ui.heading :level="3" size="heading-sm" id="tabs-initial-tab">Initial Tab</x-ui.heading>
                    <p class="text-sm text-muted">Use the <code class="bg-subtle px-1 py-0.5 rounded-subtle">default-tab</code> prop to open a specific tab on load.</p>

                    <x-organizers.tabs :tabs="$styleguideTabs" default-tab="settings" theme-color="primary">
                        <x-organizers.tab-item id="home">
                            <p class="text-sm text-secondary">Home content. This tab is not selected by default.</p>
                        </x-organizers.tab-item>
                        <x-organizers.tab-item id="profile">
                            <p class="text-sm text-secondary">Profile content. This tab is not selected by default.</p>
                        </x-organizers.tab-item>
                        <x-organizers.tab-item id="settings">
                            <p class="text-sm text-secondary">Settings content. This tab is selected on load via <code class="bg-subtle px-1 py-0.5 rounded-subtle">default-tab="settings"</code>.</p>
                        </x-organizers.tab-item>
                    </x-organizers.tabs>
                </div>
            </div>
