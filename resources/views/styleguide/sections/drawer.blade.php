
            <!-- Positions -->
            <div class="space-y-default">
                <x-ui.heading :level="3" size="heading-sm" id="drawer-positions">Positions</x-ui.heading>
                <div class="space-y-default">
                    <div class="flex items-start gap-default">
                        <span class="text-sm font-medium text-secondary w-25 shrink-0">End:</span>
                        <div class="flex-1">
                            <x-ui.drawer position="end" size="md" title="Drawer End" data-ref="drawer-end">
                                <x-slot name="trigger">
                                    <x-ui.button @click="open = true">Open End</x-ui.button>
                                </x-slot>

                                <p class="text-secondary">This is a drawer that slides in from the end (right side).</p>
                            </x-ui.drawer>
                        </div>
                    </div>

                    <div class="flex items-start gap-default">
                        <span class="text-sm font-medium text-secondary w-25 shrink-0">Start:</span>
                        <div class="flex-1">
                            <x-ui.drawer position="start" size="md" title="Drawer Start" data-ref="drawer-start">
                                <x-slot name="trigger">
                                    <x-ui.button @click="open = true">Open Start</x-ui.button>
                                </x-slot>

                                <p class="text-secondary">This is a drawer that slides in from the start (left side).</p>
                            </x-ui.drawer>
                        </div>
                    </div>

                    <div class="flex items-start gap-default">
                        <span class="text-sm font-medium text-secondary w-25 shrink-0">Top:</span>
                        <div class="flex-1">
                            <x-ui.drawer position="top" title="Drawer Top" data-ref="drawer-top">
                                <x-slot name="trigger">
                                    <x-ui.button @click="open = true">Open Top</x-ui.button>
                                </x-slot>

                                <p class="text-secondary">This is a drawer that slides down from the top.</p>
                            </x-ui.drawer>
                        </div>
                    </div>

                    <div class="flex items-start gap-default">
                        <span class="text-sm font-medium text-secondary w-25 shrink-0">Bottom:</span>
                        <div class="flex-1">
                            <x-ui.drawer position="bottom" title="Drawer Bottom" data-ref="drawer-bottom">
                                <x-slot name="trigger">
                                    <x-ui.button @click="open = true">Open Bottom</x-ui.button>
                                </x-slot>

                                <p class="text-secondary">This is a drawer that slides up from the bottom.</p>
                            </x-ui.drawer>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Sizes -->
            <div class="space-y-default">
                <x-ui.heading :level="3" size="heading-sm" id="drawer-sizes">Sizes</x-ui.heading>

                <div class="space-y-default">
                    <div class="flex items-start gap-default">
                        <span class="text-sm font-medium text-secondary w-25 shrink-0">XS:</span>
                        <div class="flex-1">
                            <x-ui.drawer position="end" size="xs" title="Small Drawer" data-ref="drawer-xs">
                                <x-slot name="trigger">
                                    <x-ui.button size="sm" @click="open = true">Open XS</x-ui.button>
                                </x-slot>

                                <p class="text-sm text-secondary">Extra small size drawer.</p>
                            </x-ui.drawer>
                        </div>
                    </div>

                    <div class="flex items-start gap-default">
                        <span class="text-sm font-medium text-secondary w-25 shrink-0">SM:</span>
                        <div class="flex-1">
                            <x-ui.drawer position="end" size="sm" title="Small Drawer" data-ref="drawer-sm">
                                <x-slot name="trigger">
                                    <x-ui.button size="sm" @click="open = true">Open SM</x-ui.button>
                                </x-slot>

                                <p class="text-sm text-secondary">Small size drawer.</p>
                            </x-ui.drawer>
                        </div>
                    </div>

                    <div class="flex items-start gap-default">
                        <span class="text-sm font-medium text-secondary w-25 shrink-0">MD:</span>
                        <div class="flex-1">
                            <x-ui.drawer position="end" size="md" title="Medium Drawer" data-ref="drawer-md">
                                <x-slot name="trigger">
                                    <x-ui.button size="sm" @click="open = true">Open MD</x-ui.button>
                                </x-slot>

                                <p class="text-sm text-secondary">Medium size drawer (default).</p>
                            </x-ui.drawer>
                        </div>
                    </div>

                    <div class="flex items-start gap-default">
                        <span class="text-sm font-medium text-secondary w-25 shrink-0">LG:</span>
                        <div class="flex-1">
                            <x-ui.drawer position="end" size="lg" title="Large Drawer" data-ref="drawer-lg">
                                <x-slot name="trigger">
                                    <x-ui.button size="sm" @click="open = true">Open LG</x-ui.button>
                                </x-slot>

                                <p class="text-sm text-secondary">Large size drawer.</p>
                            </x-ui.drawer>
                        </div>
                    </div>

                    <div class="flex items-start gap-default">
                        <span class="text-sm font-medium text-secondary w-25 shrink-0">XL:</span>
                        <div class="flex-1">
                            <x-ui.drawer position="end" size="xl" title="Extra Large Drawer" data-ref="drawer-xl">
                                <x-slot name="trigger">
                                    <x-ui.button size="sm" @click="open = true">Open XL</x-ui.button>
                                </x-slot>

                                <p class="text-sm text-secondary">Extra large size drawer.</p>
                            </x-ui.drawer>
                        </div>
                    </div>

                    <div class="flex items-start gap-default">
                        <span class="text-sm font-medium text-secondary w-25 shrink-0">XXL:</span>
                        <div class="flex-1">
                            <x-ui.drawer position="end" size="xxl" title="Extra Extra Large Drawer" data-ref="drawer-xxl">
                                <x-slot name="trigger">
                                    <x-ui.button size="sm" @click="open = true">Open XXL</x-ui.button>
                                </x-slot>
                            </x-ui.drawer>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Without Title -->
            <div class="space-y-default">
                <x-ui.heading :level="3" size="heading-sm" id="drawer-without-title">Without Title</x-ui.heading>

                <x-ui.drawer position="end" size="md" data-ref="drawer-no-title">
                    <x-slot name="trigger">
                        <x-ui.button @click="open = true">Open Without Title</x-ui.button>
                    </x-slot>

                    <div class="space-y-default">
                        <x-ui.heading :level="3" size="preamble" class="font-semibold text-primary" id="drawer-custom-header">Custom Header</x-ui.heading>
                        <p class="text-secondary">This drawer doesn't have a title prop, so you can create your own header structure.</p>
                    </div>
                </x-ui.drawer>
            </div>

            <!-- With Footer -->
            <div class="space-y-default">
                <x-ui.heading :level="3" size="heading-sm" id="drawer-with-footer">With Footer</x-ui.heading>

                <x-ui.drawer position="end" size="md" title="Drawer with Footer" data-ref="drawer-footer">
                    <x-slot name="trigger">
                        <x-ui.button @click="open = true">Open Drawer with Footer</x-ui.button>
                    </x-slot>

                    <p class="text-secondary">This drawer has a footer with action buttons.</p>

                    <x-slot name="footer">
                        <x-ui.button variant="outline" @click="open = false">Cancel</x-ui.button>
                        <x-ui.button color="primary" @click="open = false">Apply</x-ui.button>
                    </x-slot>
                </x-ui.drawer>
            </div>
