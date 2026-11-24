
            <!-- Heading Levels -->
            <div class="space-y-relaxed">
                <div class="space-y-default">
                    <x-ui.heading :level="3" size="heading-sm" id="typography-heading-levels">Heading Levels</x-ui.heading>
                    <p class="text-sm text-muted">Default heading styles for each level (h1-h6).</p>
                </div>
                
                <div class="space-y-default">
                    <div>
                        <span class="text-xs font-mono text-muted">h1</span>
                        <x-ui.heading :level="1">Heading Level 1</x-ui.heading>
                    </div>
                    <div>
                        <span class="text-xs font-mono text-muted">h2</span>
                        <x-ui.heading :level="2">Heading Level 2</x-ui.heading>
                    </div>
                    <div>
                        <span class="text-xs font-mono text-muted">h3</span>
                        <x-ui.heading :level="3" id="typography-heading-level-3">Heading Level 3</x-ui.heading>
                    </div>
                    <div>
                        <span class="text-xs font-mono text-muted">h4</span>
                        <x-ui.heading :level="4">Heading Level 4</x-ui.heading>
                    </div>
                    <div>
                        <span class="text-xs font-mono text-muted">h5</span>
                        <x-ui.heading :level="5">Heading Level 5</x-ui.heading>
                    </div>
                    <div>
                        <span class="text-xs font-mono text-muted">h6</span>
                        <x-ui.heading :level="6">Heading Level 6</x-ui.heading>
                    </div>
                </div>
            </div>

            <!-- Heading Sizes -->
            <div class="space-y-relaxed">
                <div class="space-y-default">
                    <x-ui.heading :level="3" size="heading-sm" id="typography-heading-sizes">Heading Sizes</x-ui.heading>
                    <p class="text-sm text-muted">All available sizes applied to h2 level. You can combine any level with any size.</p>
                </div>
                
                <div class="space-y-default">
                    <div class="flex items-center gap-default">
                        <span class="text-sm font-medium text-secondary w-25 shrink-0">Heading sm:</span>
                        <x-ui.heading :level="2" size="heading-sm">Heading small</x-ui.heading>
                    </div>
                    <div class="flex items-center gap-default">
                        <span class="text-sm font-medium text-secondary w-25 shrink-0">Heading md:</span>
                        <x-ui.heading :level="2" size="heading-md">Heading medium</x-ui.heading>
                    </div>
                    <div class="flex items-center gap-default">
                        <span class="text-sm font-medium text-secondary w-25 shrink-0">Heading lg:</span>
                        <x-ui.heading :level="2" size="heading-lg">Heading large</x-ui.heading>
                    </div>
                    <div class="flex items-center gap-default">
                        <span class="text-sm font-medium text-secondary w-25 shrink-0">Heading xl:</span>
                        <x-ui.heading :level="2" size="heading-xl">Heading extra large</x-ui.heading>
                    </div>
                    <div class="flex items-center gap-default">
                        <span class="text-sm font-medium text-secondary w-25 shrink-0">Display sm:</span>
                        <x-ui.heading :level="2" size="display-sm">Display small</x-ui.heading>
                    </div>
                    <div class="flex items-center gap-default">
                        <span class="text-sm font-medium text-secondary w-25 shrink-0">Display md:</span>
                        <x-ui.heading :level="2" size="display-md">Display medium</x-ui.heading>
                    </div>
                </div>
            </div>

            <!-- Level and Size Combinations -->
            <div class="space-y-relaxed">
                <div class="space-y-default">
                    <x-ui.heading :level="3" size="heading-sm" id="typography-level-and-size-combinations">Level and Size Combinations</x-ui.heading>
                    <p class="text-sm text-muted">Examples of combining different heading levels with custom sizes.</p>
                </div>
                
                <div class="space-y-default">
                    <div class="flex items-center gap-default">
                        <span class="text-sm font-medium text-secondary w-25 shrink-0">h1:</span>
                        <x-ui.heading :level="1" size="heading-md">H1 with heading medium</x-ui.heading>
                    </div>
                    <div class="flex items-center gap-default">
                        <span class="text-sm font-medium text-secondary w-25 shrink-0">h3:</span>
                        <x-ui.heading :level="3" size="heading-sm" id="typography-h3-with-heading-small">H3 with heading small</x-ui.heading>
                    </div>
                    <div class="flex items-center gap-default">
                        <span class="text-sm font-medium text-secondary w-25 shrink-0">h4:</span>
                        <x-ui.heading :level="4" size="preamble">H4 with preamble</x-ui.heading>
                    </div>
                    <div class="flex items-center gap-default">
                        <span class="text-sm font-medium text-secondary w-25 shrink-0">h6:</span>
                        <x-ui.heading :level="6" size="caption">H6 with caption</x-ui.heading>
                    </div>
                </div>
            </div>

            <!-- Paragraphs -->
            <div class="space-y-relaxed">
                <div class="space-y-default">
                    <x-ui.heading :level="3" size="heading-sm" id="typography-paragraphs">Paragraphs</x-ui.heading>
                    <p class="text-sm text-muted">Standard paragraph styles and text sizes.</p>
                </div>
                
                <div class="space-y-default">
                    <div class="flex items-start gap-default">
                        <span class="text-sm font-medium text-secondary w-25 shrink-0">Caption:</span>
                        <p class="text-caption text-secondary">Caption</p>
                    </div>

                    <div class="flex items-start gap-default">
                        <span class="text-sm font-medium text-secondary w-25 shrink-0">Interface:</span>
                        <p class="text-interface text-secondary">Interface</p>
                    </div>

                    <div class="flex items-start gap-default">
                        <span class="text-sm font-medium text-secondary w-25 shrink-0">Body:</span>
                        <p class="text-body text-secondary">Body</p>
                    </div>

                    <div class="flex items-start gap-default">
                        <span class="text-sm font-medium text-secondary w-25 shrink-0">Preamble:</span>
                        <p class="text-preamble text-secondary">Preamble</p>
                    </div>

                    <div class="flex items-start gap-default">
                        <span class="text-sm font-medium text-secondary w-25 shrink-0">Multiple:</span>
                        <div class="space-y-default">
                            <p class="text-secondary">This is the first paragraph in a series. It demonstrates how multiple paragraphs work together to create readable content blocks.</p>
                            <p class="text-secondary">This is the second paragraph. It shows proper spacing between paragraphs, making the content easy to scan and read.</p>
                            <p class="text-secondary">This is the third paragraph. Together, these paragraphs form a cohesive text block that's both visually appealing and functional.</p>
                        </div>
                    </div>
                </div>
            </div>
