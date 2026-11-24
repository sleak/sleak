
            <!-- Default 12-Column Grid -->
            <div class="space-y-relaxed">
                <div class="space-y-default">
                    <x-ui.heading :level="3" size="heading-sm" id="grid-default-12-column-grid">Default 12-Column Grid</x-ui.heading>
                    <p class="text-sm text-muted">By default, the grid uses 12 columns. Each column can span 1-12 columns.</p>
                </div>
                
                <x-organizers.grid gap="default">
                    <x-organizers.grid-column size="12">
                        <div class="p-4 border-2 border-dashed border-brand-info rounded-large text-center text-sm text-secondary">Full width (12 columns)</div>
                    </x-organizers.grid-column>
                    <x-organizers.grid-column size="6">
                        <div class="p-4 border-2 border-dashed border-brand-info rounded-large text-center text-sm text-secondary">Half width (6 columns)</div>
                    </x-organizers.grid-column>
                    <x-organizers.grid-column size="6">
                        <div class="p-4 border-2 border-dashed border-brand-info rounded-large text-center text-sm text-secondary">Half width (6 columns)</div>
                    </x-organizers.grid-column>
                    <x-organizers.grid-column size="4">
                        <div class="p-4 border-2 border-dashed border-brand-info rounded-large text-center text-sm text-secondary">4 columns</div>
                    </x-organizers.grid-column>
                    <x-organizers.grid-column size="4">
                        <div class="p-4 border-2 border-dashed border-brand-info rounded-large text-center text-sm text-secondary">4 columns</div>
                    </x-organizers.grid-column>
                    <x-organizers.grid-column size="4">
                        <div class="p-4 border-2 border-dashed border-brand-info rounded-large text-center text-sm text-secondary">4 columns</div>
                    </x-organizers.grid-column>
                    <x-organizers.grid-column size="3">
                        <div class="p-4 border-2 border-dashed border-brand-info rounded-large text-center text-sm text-secondary">3 columns</div>
                    </x-organizers.grid-column>
                    <x-organizers.grid-column size="3">
                        <div class="p-4 border-2 border-dashed border-brand-info rounded-large text-center text-sm text-secondary">3 columns</div>
                    </x-organizers.grid-column>
                    <x-organizers.grid-column size="3">
                        <div class="p-4 border-2 border-dashed border-brand-info rounded-large text-center text-sm text-secondary">3 columns</div>
                    </x-organizers.grid-column>
                    <x-organizers.grid-column size="3">
                        <div class="p-4 border-2 border-dashed border-brand-info rounded-large text-center text-sm text-secondary">3 columns</div>
                    </x-organizers.grid-column>
                </x-organizers.grid>
            </div>

            <!-- Custom Column Counts -->
            <div class="space-y-relaxed">
                <div class="space-y-default">
                    <x-ui.heading :level="3" size="heading-sm" id="grid-custom-column-counts">Custom Column Counts</x-ui.heading>
                    <p class="text-sm text-muted">You can specify a custom number of columns. Child elements will automatically be sized relative to the grid.</p>
                </div>
                <div class="space-y-large">
                    <div class="space-y-compact">
                        <x-ui.heading :level="4" size="heading-sm">6-Column Grid</x-ui.heading>
                        <x-organizers.grid cols="6" gap="default">
                            <x-organizers.grid-column size="2">
                                <div class="p-4 border-2 border-dashed border-brand-success rounded-large text-center text-sm text-secondary">2/6 columns</div>
                            </x-organizers.grid-column>
                            <x-organizers.grid-column size="2">
                                <div class="p-4 border-2 border-dashed border-brand-success rounded-large text-center text-sm text-secondary">2/6 columns</div>
                            </x-organizers.grid-column>
                            <x-organizers.grid-column size="2">
                                <div class="p-4 border-2 border-dashed border-brand-success rounded-large text-center text-sm text-secondary">2/6 columns</div>
                            </x-organizers.grid-column>
                        </x-organizers.grid>
                    </div>

                    <div class="space-y-compact">
                        <x-ui.heading :level="4" size="heading-sm">4-Column Grid</x-ui.heading>
                        <x-organizers.grid cols="4" gap="default">
                            <x-organizers.grid-column size="1">
                                <div class="p-4 border-2 border-dashed border-brand-secondary rounded-large text-center text-sm text-secondary">1/4 columns</div>
                            </x-organizers.grid-column>
                            <x-organizers.grid-column size="1">
                                <div class="p-4 border-2 border-dashed border-brand-secondary rounded-large text-center text-sm text-secondary">1/4 columns</div>
                            </x-organizers.grid-column>
                            <x-organizers.grid-column size="1">
                                <div class="p-4 border-2 border-dashed border-brand-secondary rounded-large text-center text-sm text-secondary">1/4 columns</div>
                            </x-organizers.grid-column>
                            <x-organizers.grid-column size="1">
                                <div class="p-4 border-2 border-dashed border-brand-secondary rounded-large text-center text-sm text-secondary">1/4 columns</div>
                            </x-organizers.grid-column>
                        </x-organizers.grid>
                    </div>

                    <div class="space-y-compact">
                        <x-ui.heading :level="4" size="heading-sm">3-Column Grid</x-ui.heading>
                        <x-organizers.grid cols="3" cols-md="" gap="default">
                            <x-organizers.grid-column size="1">
                                <div class="p-4 border-2 border-dashed border-brand-warning rounded-large text-center text-sm text-secondary">1/3 columns</div>
                            </x-organizers.grid-column>
                            <x-organizers.grid-column size="1">
                                <div class="p-4 border-2 border-dashed border-brand-warning rounded-large text-center text-sm text-secondary">1/3 columns</div>
                            </x-organizers.grid-column>
                            <x-organizers.grid-column size="1">
                                <div class="p-4 border-2 border-dashed border-brand-warning rounded-large text-center text-sm text-secondary">1/3 columns</div>
                            </x-organizers.grid-column>
                        </x-organizers.grid>
                    </div>
                </div>
            </div>

            <!-- Responsive Column Counts -->
            <div class="space-y-relaxed">
                <div class="space-y-default">
                    <x-ui.heading :level="3" size="heading-sm" id="grid-responsive-column-counts">Responsive Column Counts</x-ui.heading>
                    <p class="text-sm text-muted">Change the number of columns at different breakpoints.</p>
                </div>
                <x-organizers.grid cols="1" cols-md="3" cols-lg="6" gap="default">
                    <x-organizers.grid-column size="1">
                        <div class="p-4 border-2 border-dashed border-brand-info rounded-large text-center text-sm text-secondary">1 column on mobile, 1/3 on md, 1/6 on lg</div>
                    </x-organizers.grid-column>
                    <x-organizers.grid-column size="1">
                        <div class="p-4 border-2 border-dashed border-brand-info rounded-large text-center text-sm text-secondary">1 column on mobile, 1/3 on md, 1/6 on lg</div>
                    </x-organizers.grid-column>
                    <x-organizers.grid-column size="1">
                        <div class="p-4 border-2 border-dashed border-brand-info rounded-large text-center text-sm text-secondary">1 column on mobile, 1/3 on md, 1/6 on lg</div>
                    </x-organizers.grid-column>
                    <x-organizers.grid-column size="1">
                        <div class="p-4 border-2 border-dashed border-brand-info rounded-large text-center text-sm text-secondary">1 column on mobile, 1/3 on md, 1/6 on lg</div>
                    </x-organizers.grid-column>
                    <x-organizers.grid-column size="1">
                        <div class="p-4 border-2 border-dashed border-brand-info rounded-large text-center text-sm text-secondary">1 column on mobile, 1/3 on md, 1/6 on lg</div>
                    </x-organizers.grid-column>
                    <x-organizers.grid-column size="1">
                        <div class="p-4 border-2 border-dashed border-brand-info rounded-large text-center text-sm text-secondary">1 column on mobile, 1/3 on md, 1/6 on lg</div>
                    </x-organizers.grid-column>
                </x-organizers.grid>
            </div>

            <!-- Gap Variations -->
            <div class="space-y-relaxed">
                <div class="space-y-default">
                    <x-ui.heading :level="3" size="heading-sm" id="grid-gap-variations">Gap Variations</x-ui.heading>
                    <p class="text-sm text-muted">Control the spacing between grid items.</p>
                </div>
                
                <div class="space-y-large">
                    <div class="space-y-compact">
                        <x-ui.heading :level="4" size="heading-sm">Compact</x-ui.heading>
                        <x-organizers.grid gap="compact">
                            <x-organizers.grid-column size="4">
                                <div class="p-4 border-2 border-dashed border-pink-400 rounded-large text-center text-sm text-secondary">Column 1</div>
                            </x-organizers.grid-column>
                            <x-organizers.grid-column size="4">
                                <div class="p-4 border-2 border-dashed border-pink-400 rounded-large text-center text-sm text-secondary">Column 2</div>
                            </x-organizers.grid-column>
                            <x-organizers.grid-column size="4">
                                <div class="p-4 border-2 border-dashed border-pink-400 rounded-large text-center text-sm text-secondary">Column 3</div>
                            </x-organizers.grid-column>
                        </x-organizers.grid>
                    </div>

                    <div class="space-y-compact">
                        <x-ui.heading :level="4" size="heading-sm">Default</x-ui.heading>
                        <x-organizers.grid gap="default">
                            <x-organizers.grid-column size="4">
                                <div class="p-4 border-2 border-dashed border-pink-400 rounded-large text-center text-sm text-secondary">Column 1</div>
                            </x-organizers.grid-column>
                            <x-organizers.grid-column size="4">
                                <div class="p-4 border-2 border-dashed border-pink-400 rounded-large text-center text-sm text-secondary">Column 2</div>
                            </x-organizers.grid-column>
                            <x-organizers.grid-column size="4">
                                <div class="p-4 border-2 border-dashed border-pink-400 rounded-large text-center text-sm text-secondary">Column 3</div>
                            </x-organizers.grid-column>
                        </x-organizers.grid>
                    </div>

                    <div class="space-y-compact">
                        <x-ui.heading :level="4" size="heading-sm">Large</x-ui.heading>
                        <x-organizers.grid gap="large">
                            <x-organizers.grid-column size="4">
                                <div class="p-4 border-2 border-dashed border-pink-400 rounded-large text-center text-sm text-secondary">Column 1</div>
                            </x-organizers.grid-column>
                            <x-organizers.grid-column size="4">
                                <div class="p-4 border-2 border-dashed border-pink-400 rounded-large text-center text-sm text-secondary">Column 2</div>
                            </x-organizers.grid-column>
                            <x-organizers.grid-column size="4">
                                <div class="p-4 border-2 border-dashed border-pink-400 rounded-large text-center text-sm text-secondary">Column 3</div>
                            </x-organizers.grid-column>
                        </x-organizers.grid>
                    </div>
                </div>
            </div>

            <!-- GridColumn Size Examples -->
            <div class="space-y-relaxed">
                <div class="space-y-default">
                    <x-ui.heading :level="3" size="heading-sm" id="grid-gridcolumn-size-examples">GridColumn Size Examples</x-ui.heading>
                    <p class="text-sm text-muted">Control how many columns each grid item spans.</p>
                </div>
                <x-organizers.grid gap="default">
                    <x-organizers.grid-column size="12">
                        <div class="p-4 border-2 border-dashed border-teal-400 rounded-large text-center text-sm text-secondary">Full width (size="12")</div>
                    </x-organizers.grid-column>
                    <x-organizers.grid-column size="8">
                        <div class="p-4 border-2 border-dashed border-teal-400 rounded-large text-center text-sm text-secondary">8 columns (size="8")</div>
                    </x-organizers.grid-column>
                    <x-organizers.grid-column size="4">
                        <div class="p-4 border-2 border-dashed border-teal-400 rounded-large text-center text-sm text-secondary">4 columns (size="4")</div>
                    </x-organizers.grid-column>
                    <x-organizers.grid-column size="6">
                        <div class="p-4 border-2 border-dashed border-teal-400 rounded-large text-center text-sm text-secondary">6 columns (size="6")</div>
                    </x-organizers.grid-column>
                    <x-organizers.grid-column size="3">
                        <div class="p-4 border-2 border-dashed border-teal-400 rounded-large text-center text-sm text-secondary">3 columns (size="3")</div>
                    </x-organizers.grid-column>
                    <x-organizers.grid-column size="3">
                        <div class="p-4 border-2 border-dashed border-teal-400 rounded-large text-center text-sm text-secondary">3 columns (size="3")</div>
                    </x-organizers.grid-column>
                </x-organizers.grid>
            </div>

            <!-- GridColumn Start Examples (Offset) -->
            <div class="space-y-relaxed">
                <div class="space-y-default">
                    <x-ui.heading :level="3" size="heading-sm" id="grid-gridcolumn-start-examples-offset">GridColumn Start Examples (Offset)</x-ui.heading>
                    <p class="text-sm text-muted">Use the start prop to offset columns or position them at specific grid lines.</p>
                </div>
                <x-organizers.grid gap="default">
                    <x-organizers.grid-column size="4" start="1">
                        <div class="p-4 border-2 border-dashed border-brand-warning rounded-large text-center text-sm text-secondary">Starts at column 1</div>
                    </x-organizers.grid-column>
                    <x-organizers.grid-column size="4" start="5">
                        <div class="p-4 border-2 border-dashed border-brand-warning rounded-large text-center text-sm text-secondary">Starts at column 5</div>
                    </x-organizers.grid-column>
                    <x-organizers.grid-column size="4" start="9">
                        <div class="p-4 border-2 border-dashed border-brand-warning rounded-large text-center text-sm text-secondary">Starts at column 9</div>
                    </x-organizers.grid-column>
                    <x-organizers.grid-column size="6" start="2">
                        <div class="p-4 border-2 border-dashed border-brand-warning rounded-large text-center text-sm text-secondary">6 columns starting at column 2</div>
                    </x-organizers.grid-column>
                    <x-organizers.grid-column size="3" start="9">
                        <div class="p-4 border-2 border-dashed border-brand-warning rounded-large text-center text-sm text-secondary">3 columns starting at column 9</div>
                    </x-organizers.grid-column>
                </x-organizers.grid>
            </div>

            <!-- Responsive GridColumn Sizes -->
            <div class="space-y-relaxed">
                <div class="space-y-default">
                    <x-ui.heading :level="3" size="heading-sm" id="grid-responsive-gridcolumn-sizes">Responsive GridColumn Sizes</x-ui.heading>
                    <p class="text-sm text-muted">Change column spans at different breakpoints.</p>
                </div>
                <x-organizers.grid gap="default">
                    <x-organizers.grid-column size="12" size-md="6" size-lg="4">
                        <div class="p-4 border-2 border-dashed border-cyan-400 rounded-large text-center text-sm text-secondary">Full on mobile, half on md, 1/3 on lg</div>
                    </x-organizers.grid-column>
                    <x-organizers.grid-column size="12" size-md="6" size-lg="4">
                        <div class="p-4 border-2 border-dashed border-cyan-400 rounded-large text-center text-sm text-secondary">Full on mobile, half on md, 1/3 on lg</div>
                    </x-organizers.grid-column>
                    <x-organizers.grid-column size="12" size-md="12" size-lg="4">
                        <div class="p-4 border-2 border-dashed border-cyan-400 rounded-large text-center text-sm text-secondary">Full on mobile and md, 1/3 on lg</div>
                    </x-organizers.grid-column>
                </x-organizers.grid>
            </div>

            <!-- Align Examples -->
            <div class="space-y-relaxed">
                <div class="space-y-default">
                    <x-ui.heading :level="3" size="heading-sm" id="grid-align-examples">Align Examples</x-ui.heading>
                    <p class="text-sm text-muted">Control vertical alignment of grid items within their grid cells.</p>
                </div>
                <div class="space-y-large">
                    <div class="space-y-compact">
                        <x-ui.heading :level="4" size="heading-sm">Align: Start (Default)</x-ui.heading>
                        <x-organizers.grid gap="default" align="start">
                            <x-organizers.grid-column size="4">
                                <div class="p-8 border-2 border-dashed border-brand-secondary rounded-large text-center text-sm text-secondary">Tall Item</div>
                            </x-organizers.grid-column>
                            <x-organizers.grid-column size="4">
                                <div class="p-4 border-2 border-dashed border-brand-secondary rounded-large text-center text-sm text-secondary">Short Item</div>
                            </x-organizers.grid-column>
                            <x-organizers.grid-column size="4">
                                <div class="p-6 border-2 border-dashed border-brand-secondary rounded-large text-center text-sm text-secondary">Medium Item</div>
                            </x-organizers.grid-column>
                        </x-organizers.grid>
                    </div>

                    <div class="space-y-compact">
                        <x-ui.heading :level="4" size="heading-sm">Align: Center</x-ui.heading>
                        <x-organizers.grid gap="default" align="center">
                            <x-organizers.grid-column size="4">
                                <div class="p-8 border-2 border-dashed border-brand-secondary rounded-large text-center text-sm text-secondary">Tall Item</div>
                            </x-organizers.grid-column>
                            <x-organizers.grid-column size="4">
                                <div class="p-4 border-2 border-dashed border-brand-secondary rounded-large text-center text-sm text-secondary">Short Item</div>
                            </x-organizers.grid-column>
                            <x-organizers.grid-column size="4">
                                <div class="p-6 border-2 border-dashed border-brand-secondary rounded-large text-center text-sm text-secondary">Medium Item</div>
                            </x-organizers.grid-column>
                        </x-organizers.grid>
                    </div>

                    <div class="space-y-compact">
                        <x-ui.heading :level="4" size="heading-sm">Align: End</x-ui.heading>
                        <x-organizers.grid gap="default" align="end">
                            <x-organizers.grid-column size="4">
                                <div class="p-8 border-2 border-dashed border-brand-secondary rounded-large text-center text-sm text-secondary">Tall Item</div>
                            </x-organizers.grid-column>
                            <x-organizers.grid-column size="4">
                                <div class="p-4 border-2 border-dashed border-brand-secondary rounded-large text-center text-sm text-secondary">Short Item</div>
                            </x-organizers.grid-column>
                            <x-organizers.grid-column size="4">
                                <div class="p-6 border-2 border-dashed border-brand-secondary rounded-large text-center text-sm text-secondary">Medium Item</div>
                            </x-organizers.grid-column>
                        </x-organizers.grid>
                    </div>

                    <div class="space-y-compact">
                        <x-ui.heading :level="4" size="heading-sm">Align: Stretch</x-ui.heading>
                        <x-organizers.grid gap="default" align="stretch">
                            <x-organizers.grid-column size="4">
                                <div class="p-8 border-2 border-dashed border-brand-secondary rounded-large text-center text-sm text-secondary h-full">Tall Item</div>
                            </x-organizers.grid-column>
                            <x-organizers.grid-column size="4">
                                <div class="p-4 border-2 border-dashed border-brand-secondary rounded-large text-center text-sm text-secondary h-full">Short Item</div>
                            </x-organizers.grid-column>
                            <x-organizers.grid-column size="4">
                                <div class="p-6 border-2 border-dashed border-brand-secondary rounded-large text-center text-sm text-secondary h-full">Medium Item</div>
                            </x-organizers.grid-column>
                        </x-organizers.grid>
                    </div>

                    <div class="space-y-compact">
                        <x-ui.heading :level="4" size="heading-sm">Align: Baseline</x-ui.heading>
                        <x-organizers.grid gap="default" align="baseline">
                            <x-organizers.grid-column size="4">
                                <div class="p-8 border-2 border-dashed border-brand-secondary rounded-large text-center text-sm text-secondary">Tall Item</div>
                            </x-organizers.grid-column>
                            <x-organizers.grid-column size="4">
                                <div class="p-4 border-2 border-dashed border-brand-secondary rounded-large text-center text-sm text-secondary">Short Item</div>
                            </x-organizers.grid-column>
                            <x-organizers.grid-column size="4">
                                <div class="p-6 border-2 border-dashed border-brand-secondary rounded-large text-center text-sm text-secondary">Medium Item</div>
                            </x-organizers.grid-column>
                        </x-organizers.grid>
                    </div>
                </div>
            </div>

            <!-- Order Examples -->
            <div class="space-y-relaxed">
                <div class="space-y-default">
                    <x-ui.heading :level="3" size="heading-sm" id="grid-order-examples">Order Examples</x-ui.heading>
                    <p class="text-sm text-muted">Change the visual order of grid items without changing the HTML structure.</p>
                </div>

                <x-organizers.grid gap="default">
                    <x-organizers.grid-column size="4" order="3">
                        <div class="p-4 border-2 border-dashed border-violet-400 rounded-large text-center text-sm text-secondary">Item 1 (order="3")</div>
                    </x-organizers.grid-column>
                    <x-organizers.grid-column size="4" order="1">
                        <div class="p-4 border-2 border-dashed border-violet-400 rounded-large text-center text-sm text-secondary">Item 2 (order="1")</div>
                    </x-organizers.grid-column>
                    <x-organizers.grid-column size="4" order="2">
                        <div class="p-4 border-2 border-dashed border-violet-400 rounded-large text-center text-sm text-secondary">Item 3 (order="2")</div>
                    </x-organizers.grid-column>
                </x-organizers.grid>
            </div>
