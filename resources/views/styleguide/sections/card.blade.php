
            <!-- Basic Card Examples -->
            <div class="space-y-relaxed">
                <div class="space-y-default">
                    <x-ui.heading :level="3" size="heading-sm" id="card-basic-examples">Basic Examples</x-ui.heading>
                    <p class="text-sm text-muted">Card component with different slot combinations.</p>
                </div>

                <x-organizers.grid cols="1" cols-md="2" cols-lg="3" gap="default">
                    <x-organizers.grid-column>
                        <x-content.card>
                            <p class="text-secondary">Basic card with body only. This is the default slot content.</p>
                        </x-content.card>
                    </x-organizers.grid-column>


                </x-organizers.grid>
            </div>

            <!-- Theme Colors -->
            <div class="space-y-relaxed">
                <div class="space-y-default">
                    <x-ui.heading :level="3" size="heading-sm" id="card-theme-colors">Theme Colors</x-ui.heading>
                    <p class="text-sm text-muted">Card component with different theme color variants.</p>
                </div>

                <x-organizers.grid cols="1" cols-md="2" cols-lg="3" gap="default">
                    <x-organizers.grid-column>
                        <x-content.card theme-color="primary">
                            <x-slot name="header">
                                <x-ui.heading :level="4" size="heading-sm">Primary Card</x-ui.heading>
                            </x-slot>
                            <p class="text-secondary">Card with primary theme color background.</p>
                        </x-content.card>
                    </x-organizers.grid-column>

                    <x-organizers.grid-column>
                        <x-content.card theme-color="secondary">
                            <x-slot name="header">
                                <x-ui.heading :level="4" size="heading-sm">Secondary Card</x-ui.heading>
                            </x-slot>
                            <p class="text-secondary">Card with secondary theme color background.</p>
                        </x-content.card>
                    </x-organizers.grid-column>

                    <x-organizers.grid-column>
                        <x-content.card theme-color="green">
                            <x-slot name="header">
                                <x-ui.heading :level="4" size="heading-sm">Green Card</x-ui.heading>
                            </x-slot>
                            <p class="text-secondary">Card with green theme color background.</p>
                        </x-content.card>
                    </x-organizers.grid-column>

                    <x-organizers.grid-column>
                        <x-content.card theme-color="orange">
                            <x-slot name="header">
                                <x-ui.heading :level="4" size="heading-sm">Orange Card</x-ui.heading>
                            </x-slot>
                            <p class="text-secondary">Card with orange theme color background.</p>
                        </x-content.card>
                    </x-organizers.grid-column>

                    <x-organizers.grid-column>
                        <x-content.card theme-color="red">
                            <x-slot name="header">
                                <x-ui.heading :level="4" size="heading-sm">Red Card</x-ui.heading>
                            </x-slot>
                            <p class="text-secondary">Card with red theme color background.</p>
                        </x-content.card>
                    </x-organizers.grid-column>

                    <x-organizers.grid-column>
                        <x-content.card theme-color="blue">
                            <x-slot name="header">
                                <x-ui.heading :level="4" size="heading-sm">Blue Card</x-ui.heading>
                            </x-slot>
                            <p class="text-secondary">Card with blue theme color background.</p>
                        </x-content.card>
                    </x-organizers.grid-column>
                </x-organizers.grid>
            </div>

            <!-- Image Aspect Ratios -->
            <div class="space-y-relaxed">
                <div class="space-y-default">
                    <x-ui.heading :level="3" size="heading-sm" id="card-image-aspect-ratios">Image Aspect Ratios</x-ui.heading>
                    <p class="text-sm text-muted">Card component with different image aspect ratios.</p>
                </div>

                <x-organizers.grid cols="1" cols-md="2" cols-lg="4" gap="default">
                    <x-organizers.grid-column>
                        <x-content.card image-aspect-ratio="square">
                            <x-slot name="image">
                                <img src="https://picsum.photos/600/600?random=3" alt="Square image" class="w-full h-full object-cover" />
                            </x-slot>
                            <p class="text-secondary">Square aspect ratio (1:1)</p>
                        </x-content.card>
                    </x-organizers.grid-column>

                    <x-organizers.grid-column>
                        <x-content.card image-aspect-ratio="landscape">
                            <x-slot name="image">
                                <img src="https://picsum.photos/800/450?random=4" alt="Landscape image" class="w-full h-full object-cover" />
                            </x-slot>
                            <p class="text-secondary">Landscape aspect ratio (16:9)</p>
                        </x-content.card>
                    </x-organizers.grid-column>

                    <x-organizers.grid-column>
                        <x-content.card image-aspect-ratio="portrait">
                            <x-slot name="image">
                                <img src="https://picsum.photos/600/800?random=5" alt="Portrait image" class="w-full h-full object-cover" />
                            </x-slot>
                            <p class="text-secondary">Portrait aspect ratio (4:3)</p>
                        </x-content.card>
                    </x-organizers.grid-column>

                    <x-organizers.grid-column>
                        <x-content.card image-aspect-ratio="wide">
                            <x-slot name="image">
                                <img src="https://picsum.photos/840/360?random=6" alt="Wide image" class="w-full h-full object-cover" />
                            </x-slot>
                            <p class="text-secondary">Wide aspect ratio (21:9)</p>
                        </x-content.card>
                    </x-organizers.grid-column>
                </x-organizers.grid>
            </div>

            <!-- Stretch Example -->
            <div class="space-y-relaxed">
                <div class="space-y-default">
                    <x-ui.heading :level="3" size="heading-sm" id="card-stretch-in-columns">Stretch in Columns</x-ui.heading>
                    <p class="text-sm text-muted">Cards with stretch prop set to true will fill the full height in column layouts.</p>
                </div>

                <x-organizers.grid cols="1" cols-md="3" gap="default">
                    <x-organizers.grid-column>
                        <x-content.card stretch>
                            <x-slot name="header">
                                <x-ui.heading :level="4" size="heading-sm">Stretched Card</x-ui.heading>
                            </x-slot>
                            <p class="text-secondary">This card has the stretch prop enabled, so it will fill the full height of its container.</p>
                            <x-slot name="footer">
                                <x-ui.button size="sm" color="primary">Action</x-ui.button>
                            </x-slot>
                        </x-content.card>
                    </x-organizers.grid-column>

                    <x-organizers.grid-column>
                        <x-content.card stretch theme-color="primary">
                            <x-slot name="header">
                                <x-ui.heading :level="4" size="heading-sm">Stretched Primary</x-ui.heading>
                            </x-slot>
                            <p class="text-secondary">This card also stretches to match the height of the tallest card in the row.</p>
                            <x-slot name="footer">
                                <x-ui.button size="sm" variant="outline">Action</x-ui.button>
                            </x-slot>
                        </x-content.card>
                    </x-organizers.grid-column>

                    <x-organizers.grid-column>
                        <x-content.card stretch theme-color="green">
                            <x-slot name="header">
                                <x-ui.heading :level="4" size="heading-sm">Stretched Green</x-ui.heading>
                            </x-slot>
                            <p class="text-secondary">All three cards in this row have the same height because they all have stretch enabled.</p>
                            <x-slot name="footer">
                                <x-ui.button size="sm" color="success">Action</x-ui.button>
                            </x-slot>
                        </x-content.card>
                    </x-organizers.grid-column>
                </x-organizers.grid>
            </div>

            <!-- Stretched Link Examples -->
            <div class="space-y-relaxed">
                <div class="space-y-default">
                    <x-ui.heading :level="3" size="heading-sm" id="card-stretched-links">Stretched Links</x-ui.heading>
                    <p class="text-sm text-muted">Cards can have stretched links via the after slot, or buttons/links in slots can be stretched.</p>
                </div>

                <x-organizers.grid cols="1" cols-md="2" cols-lg="3" gap="default">
                    <x-organizers.grid-column>
                        <x-content.card clickable>
                            <x-slot name="image">
                                <img src="https://picsum.photos/800/600?random=31" alt="Card image" class="w-full h-full object-cover" />
                            </x-slot>
                            <x-ui.heading :level="4" size="preamble">Card with Stretched Link</x-ui.heading>
                            <p class="text-secondary ">This card has a stretched link via the after slot that covers the entire card.</p>
                            <x-slot name="after">
                                <a href="https://example.com" class="absolute inset-0" aria-label="View card"></a>
                            </x-slot>
                        </x-content.card>
                    </x-organizers.grid-column>

                    <x-organizers.grid-column>
                        <x-content.card clickable>
                            <x-slot name="image">
                                <img src="https://picsum.photos/800/600?random=32" alt="Card image" class="w-full h-full object-cover" />
                            </x-slot>
                            <x-ui.heading :level="4" size="preamble">Stretched Link Example</x-ui.heading>
                            <p class="text-secondary ">Another card with stretched link overlay covering the entire card.</p>
                            <x-slot name="after">
                                <a href="https://example.com" class="absolute inset-0" aria-label="View card"></a>
                            </x-slot>
                        </x-content.card>
                    </x-organizers.grid-column>

                    <x-organizers.grid-column>
                        <x-content.card clickable>
                            <x-slot name="image">
                                <img src="https://picsum.photos/800/600?random=33" alt="Card image" class="w-full h-full object-cover" />
                            </x-slot>
                            <x-ui.heading :level="4" size="preamble">Link Overlay Card</x-ui.heading>
                            <p class="text-secondary ">Third example of card with stretched link via after slot.</p>
                            <x-slot name="after">
                                <a href="https://example.com" class="absolute inset-0" aria-label="View card"></a>
                            </x-slot>
                        </x-content.card>
                    </x-organizers.grid-column>
                </x-organizers.grid>

                <x-organizers.grid cols="1" cols-md="2" cols-lg="3" gap="default">
                    <x-organizers.grid-column>
                        <x-content.card clickable theme-color="primary">
                            <x-slot name="image">
                                <img src="https://picsum.photos/800/600?random=34" alt="Card image" class="w-full h-full object-cover" />
                            </x-slot>
                            <x-ui.heading :level="4" size="preamble">Primary with Link</x-ui.heading>
                            <p class="text-secondary ">Card with primary theme color and stretched link overlay.</p>
                            <x-slot name="after">
                                <a href="https://example.com" class="absolute inset-0" aria-label="View card"></a>
                            </x-slot>
                        </x-content.card>
                    </x-organizers.grid-column>

                    <x-organizers.grid-column>
                        <x-content.card clickable theme-color="primary">
                            <x-slot name="image">
                                <img src="https://picsum.photos/800/600?random=35" alt="Card image" class="w-full h-full object-cover" />
                            </x-slot>
                            <x-ui.heading :level="4" size="preamble">Primary Link Card</x-ui.heading>
                            <p class="text-secondary ">Another primary themed card with stretched link.</p>
                            <x-slot name="after">
                                <a href="https://example.com" class="absolute inset-0" aria-label="View card"></a>
                            </x-slot>
                        </x-content.card>
                    </x-organizers.grid-column>

                    <x-organizers.grid-column>
                        <x-content.card clickable theme-color="primary">
                            <x-slot name="image">
                                <img src="https://picsum.photos/800/600?random=36" alt="Card image" class="w-full h-full object-cover" />
                            </x-slot>
                            <x-ui.heading :level="4" size="preamble">Primary Stretched Link</x-ui.heading>
                            <p class="text-secondary ">Third primary themed card with stretched link example.</p>
                            <x-slot name="after">
                                <a href="https://example.com" class="absolute inset-0" aria-label="View card"></a>
                            </x-slot>
                        </x-content.card>
                    </x-organizers.grid-column>
                </x-organizers.grid>
            </div>
