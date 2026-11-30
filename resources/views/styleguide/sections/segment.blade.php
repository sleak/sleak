            <!-- Segment -->
            <div class="space-y-default">
                <x-ui.heading :level="3" size="heading-sm" id="segment-segment">Segment</x-ui.heading>
                <p class="text-sm text-muted">A segmented control with a sliding thumb for a small set of options (for example language codes). Supports multiple segments, sizes, and a pill shape.</p>

                <div class="space-y-default">
                    <x-ui.heading :level="4" size="preamble">Default</x-ui.heading>
                    <p class="text-sm text-muted">Rounded corners (pill off). Clicking a segment animates the thumb before navigation.</p>
                    <div class="flex flex-wrap items-center gap-default">
                        <x-ui.segment
                            :items="[
                                ['label' => 'sv', 'href' => ''],
                                ['label' => 'en', 'href' => ''],
                            ]"
                            :active-index="0"
                            size="sm"
                            aria-label="Example language toggle"
                        />
                    </div>
                </div>

                <div class="space-y-default">
                    <x-ui.heading :level="4" size="preamble">Pill</x-ui.heading>
                    <p class="text-sm text-muted">Same as the header language switcher: rounded-pill track and thumb.</p>
                    <div class="flex flex-wrap items-center gap-default">
                        <x-ui.segment
                            :items="[
                                ['label' => 'sv', 'href' => ''],
                                ['label' => 'en', 'href' => ''],
                            ]"
                            :active-index="1"
                            size="sm"
                            :pill="true"
                            aria-label="Example pill segment"
                        />
                    </div>
                </div>

                <div class="space-y-default">
                    <x-ui.heading :level="4" size="preamble">Variable widths</x-ui.heading>
                    <p class="text-sm text-muted">Each option is as wide as its label. The pill measures the active option.</p>
                    <div class="flex flex-wrap items-center gap-default">
                        <x-ui.segment
                            :items="[
                                ['label' => 'Day'],
                                ['label' => 'Week'],
                                ['label' => 'Quarter'],
                                ['label' => 'Financial year'],
                            ]"
                            :active-index="0"
                            size="md"
                            :pill="true"
                            aria-label="Example period"
                        />
                    </div>
                </div>

                <div class="space-y-default">
                    <x-ui.heading :level="4" size="preamble">White track</x-ui.heading>
                    <p class="text-sm text-muted"><code class="bg-subtle px-1 py-0.5 rounded-subtle">track="page"</code> gives a white track with a grey pill, for use on a grey surface.</p>
                    <div class="flex flex-wrap items-center gap-default rounded-large bg-subtle p-default">
                        <x-ui.segment
                            :items="[
                                ['label' => 'sv', 'href' => ''],
                                ['label' => 'en', 'href' => ''],
                            ]"
                            :active-index="0"
                            size="sm"
                            track="page"
                            aria-label="Example white track segment"
                        />
                        <x-ui.segment
                            :items="[
                                ['label' => 'One', 'href' => ''],
                                ['label' => 'Two', 'href' => ''],
                                ['label' => 'Three', 'href' => ''],
                            ]"
                            :active-index="1"
                            size="sm"
                            :pill="true"
                            track="page"
                            aria-label="Example white track pill segment"
                        />
                    </div>
                </div>

                <div class="space-y-default">
                    <x-ui.heading :level="4" size="preamble">Segment sizes</x-ui.heading>
                    <p class="text-sm text-muted">Size follows the same scale as buttons.</p>
                    <div class="space-y-default max-w-xl">
                        <div class="flex items-center gap-default">
                            <span class="text-sm font-bold text-secondary w-16 shrink-0">XS:</span>
                            <x-ui.segment
                                class="flex-1 min-w-0"
                                size="xs"
                                :pill="true"
                                :items="[
                                    ['label' => 'One', 'href' => ''],
                                    ['label' => 'Two', 'href' => ''],
                                    ['label' => 'Three', 'href' => ''],
                                ]"
                                :active-index="0"
                                aria-label="Extra small segment"
                            />
                        </div>
                        <div class="flex items-center gap-default">
                            <span class="text-sm font-bold text-secondary w-16 shrink-0">SM:</span>
                            <x-ui.segment
                                class="flex-1 min-w-0"
                                size="sm"
                                :pill="true"
                                :items="[
                                    ['label' => 'One', 'href' => ''],
                                    ['label' => 'Two', 'href' => ''],
                                    ['label' => 'Three', 'href' => ''],
                                ]"
                                :active-index="0"
                                aria-label="Small segment"
                            />
                        </div>
                        <div class="flex items-center gap-default">
                            <span class="text-sm font-bold text-secondary w-16 shrink-0">MD:</span>
                            <x-ui.segment
                                class="flex-1 min-w-0"
                                size="md"
                                :pill="true"
                                :items="[
                                    ['label' => 'One', 'href' => ''],
                                    ['label' => 'Two', 'href' => ''],
                                    ['label' => 'Three', 'href' => ''],
                                ]"
                                :active-index="0"
                                aria-label="Medium segment"
                            />
                        </div>
                        <div class="flex items-center gap-default">
                            <span class="text-sm font-bold text-secondary w-16 shrink-0">LG:</span>
                            <x-ui.segment
                                class="flex-1 min-w-0"
                                size="lg"
                                :pill="true"
                                :items="[
                                    ['label' => 'One', 'href' => ''],
                                    ['label' => 'Two', 'href' => ''],
                                    ['label' => 'Three', 'href' => ''],
                                ]"
                                :active-index="0"
                                aria-label="Large segment"
                            />
                        </div>
                        <div class="flex items-center gap-default">
                            <span class="text-sm font-bold text-secondary w-16 shrink-0">XL:</span>
                            <x-ui.segment
                                class="flex-1 min-w-0"
                                size="xl"
                                :pill="true"
                                :items="[
                                    ['label' => 'One', 'href' => ''],
                                    ['label' => 'Two', 'href' => ''],
                                    ['label' => 'Three', 'href' => ''],
                                ]"
                                :active-index="0"
                                aria-label="Extra large segment"
                            />
                        </div>
                    </div>
                </div>
            </div>
