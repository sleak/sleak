
            <!-- Basic Image Card Examples -->
            <div class="space-y-relaxed">
                <div class="space-y-default">
                    <x-ui.heading :level="3" size="heading-sm" id="image-card-basic-examples">Basic Examples</x-ui.heading>
                    <p class="text-sm text-muted">Image card component with image positioned behind the content as a background.</p>
                </div>

                <x-organizers.grid cols="1" cols-md="2" cols-lg="3" gap="default">
                    <x-organizers.grid-column>
                        <x-content.image-card>
                            <x-slot name="image">
                                <img src="https://picsum.photos/800/600?random=100" alt="Card image" class="w-full h-full object-cover" />
                            </x-slot>

                            <x-ui.heading :level="4" size="preamble">Basic Image Card</x-ui.heading>
                            <p class="line-clamp-2">Image positioned behind the content as a background.</p>
                        </x-content.image-card>
                    </x-organizers.grid-column>

                    <x-organizers.grid-column>
                        <x-content.image-card>
                            <x-slot name="image">
                                <img src="https://picsum.photos/800/600?random=101" alt="Card image" class="w-full h-full object-cover" />
                            </x-slot>

                            <x-ui.heading :level="4" size="preamble">Image Background</x-ui.heading>
                            <p class="line-clamp-2">Content appears above the background image with proper z-index layering.</p>
                        </x-content.image-card>
                    </x-organizers.grid-column>

                    <x-organizers.grid-column>
                        <x-content.image-card>
                            <x-slot name="image">
                                <img src="https://picsum.photos/800/600?random=102" alt="Card image" class="w-full h-full object-cover" />
                            </x-slot>
                            
                            <x-ui.heading :level="4" size="preamble">No Header/Footer</x-ui.heading>
                            <p class="line-clamp-2">Image card only has body content, no header or footer slots.</p>
                        </x-content.image-card>
                    </x-organizers.grid-column>
                </x-organizers.grid>
            </div>

            <!-- Stretched Links -->
            <div class="space-y-relaxed">
                <div class="space-y-default">
                    <x-ui.heading :level="3" size="heading-sm" id="image-card-stretched-links">Stretched Links</x-ui.heading>
                    <p class="text-sm text-muted">Image cards can have stretched links via the after slot.</p>
                </div>

                <x-organizers.grid cols="1" cols-md="2" cols-lg="3" gap="default">
                    <x-organizers.grid-column>
                        <x-content.image-card>
                            <x-slot name="image">
                                <img src="https://picsum.photos/800/600?random=107" alt="Card image" class="w-full h-full object-cover" />
                            </x-slot>

                            <x-ui.heading :level="4" size="preamble">Image Card with Stretched Link</x-ui.heading>
                            
                            <p class="line-clamp-2">This image card has a stretched link via the after slot that covers the entire card.</p>
                            
                            <x-slot name="after">
                                <a href="https://example.com" class="pointer-events-auto rounded-default absolute inset-0 z-20 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-inset focus-visible:ring-accent" aria-label="View card"></a>
                            </x-slot>
                        </x-content.image-card>
                    </x-organizers.grid-column>

                    <x-organizers.grid-column>
                        <x-content.image-card>
                            <x-slot name="image">
                                <img src="https://picsum.photos/800/600?random=108" alt="Card image" class="w-full h-full object-cover" />
                            </x-slot>

                            <x-ui.heading :level="4" size="preamble">Stretched Link Example</x-ui.heading>
                            
                            <p class="line-clamp-2">Another image card with stretched link overlay covering the entire component.</p>
                            
                            <x-slot name="after">
                                <a href="https://example.com" class="pointer-events-auto rounded-default absolute inset-0 z-20 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-inset focus-visible:ring-accent" aria-label="View card"></a>
                            </x-slot>
                        </x-content.image-card>
                    </x-organizers.grid-column>

                    <x-organizers.grid-column>
                        <x-content.image-card>
                            <x-slot name="image">
                                <img src="https://picsum.photos/800/600?random=109" alt="Card image" class="w-full h-full object-cover" />
                            </x-slot>
                            
                            <x-ui.heading :level="4" size="preamble">Link Overlay Image Card</x-ui.heading>
                            
                            <p class="line-clamp-2">Third example of image card with stretched link via after slot.</p>
                            
                            <x-slot name="after">
                                <a href="https://example.com" class="pointer-events-auto rounded-default absolute inset-0 z-20 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-inset focus-visible:ring-accent" aria-label="View card"></a>
                            </x-slot>
                        </x-content.image-card>
                    </x-organizers.grid-column>
                </x-organizers.grid>
            </div>

            <!-- Clickable with Image Zoom -->
            <div class="space-y-relaxed">
                <div class="space-y-default">
                    <x-ui.heading :level="3" size="heading-sm" id="image-card-clickable-with-image-zoom">Clickable with Image Zoom</x-ui.heading>
                    <p class="text-sm text-muted">When clickable is enabled, the image zooms on hover instead of scaling the entire card.</p>
                </div>

                <x-organizers.grid cols="1" cols-md="2" cols-lg="3" gap="default">
                    <x-organizers.grid-column>
                        <x-content.image-card clickable>
                            <x-slot name="image">
                                <img src="https://picsum.photos/800/600?random=110" alt="Card image" class="w-full h-full object-cover" />
                            </x-slot>

                            <x-ui.heading :level="4" size="preamble">Clickable Image Card</x-ui.heading>
                            
                            <p class="line-clamp-2">Hover to see the image zoom effect. The card itself doesn't scale.</p>
                        </x-content.image-card>
                    </x-organizers.grid-column>

                    <x-organizers.grid-column>
                        <x-content.image-card clickable>
                            <x-slot name="image">
                                <img src="https://picsum.photos/800/600?random=111" alt="Card image" class="w-full h-full object-cover" />
                            </x-slot>

                            <x-ui.heading :level="4" size="preamble">Image Zoom Effect</x-ui.heading>
                            
                            <p class="line-clamp-2">The background image scales up on hover while the card container stays the same size.</p>
                        </x-content.image-card>
                    </x-organizers.grid-column>

                    <x-organizers.grid-column>
                        <x-content.image-card clickable>
                            <x-slot name="image">
                                <img src="https://picsum.photos/800/600?random=112" alt="Card image" class="w-full h-full object-cover" />
                            </x-slot>

                            <x-ui.heading :level="4" size="preamble">Smooth Transition</x-ui.heading>
                            
                            <p class="line-clamp-2">The zoom effect uses a smooth transition for a polished user experience.</p>
                        </x-content.image-card>
                    </x-organizers.grid-column>
                </x-organizers.grid>
            </div>

            <!-- Stretch Example -->
            <div class="space-y-relaxed">
                <div class="space-y-default">
                    <x-ui.heading :level="3" size="heading-sm" id="image-card-stretch-in-columns">Stretch in Columns</x-ui.heading>
                    <p class="text-sm text-muted">Image cards with stretch prop set to true will fill the full height in column layouts.</p>
                </div>

                <x-organizers.grid cols="1" cols-md="3" gap="default">
                    <x-organizers.grid-column>
                        <x-content.image-card stretch>
                            <x-slot name="image">
                                <img src="https://picsum.photos/800/600?random=113" alt="Card image" class="w-full h-full object-cover" />
                            </x-slot>

                            <x-ui.heading :level="4" size="preamble">Stretched Image Card</x-ui.heading>
                            
                            <p class="line-clamp-2">This image card has the stretch prop enabled, so it will fill the full height of its container.</p>
                        </x-content.image-card>
                    </x-organizers.grid-column>

                    <x-organizers.grid-column>
                        <x-content.image-card stretch>
                            <x-slot name="image">
                                <img src="https://picsum.photos/800/600?random=114" alt="Card image" class="w-full h-full object-cover" />
                            </x-slot>

                            <x-ui.heading :level="4" size="preamble">Stretched Image Card</x-ui.heading>
                            
                            <p class="line-clamp-2">This image card also stretches to match the height of the tallest card in the row. All three cards have the same height.</p>
                        </x-content.image-card>
                    </x-organizers.grid-column>

                    <x-organizers.grid-column>
                        <x-content.image-card stretch>
                            <x-slot name="image">
                                <img src="https://picsum.photos/800/600?random=115" alt="Card image" class="w-full h-full object-cover" />
                            </x-slot>

                            <x-ui.heading :level="4" size="preamble">Stretched Image Card</x-ui.heading>
                            
                            <p class="line-clamp-2">All three cards in this row have the same height because they all have stretch enabled.</p>
                        </x-content.image-card>
                    </x-organizers.grid-column>
                </x-organizers.grid>
            </div>
