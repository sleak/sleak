
            <!-- Basic Media Examples -->
            <div class="space-y-relaxed">
                <div class="space-y-default">
                    <x-ui.heading :level="3" size="heading-sm" id="media-basic-examples">Basic Examples</x-ui.heading>
                    <p class="text-sm text-muted">Media component with image and body slots.</p>
                </div>

                <x-organizers.grid cols="1" cols-md="2" gap="default">
                    <x-organizers.grid-column>
                        <x-content.media>
                            <x-slot name="image">
                                <img src="https://picsum.photos/300/300?random=7" alt="Media image" class="w-full h-auto rounded-large" />
                            </x-slot>
                            <div class="space-y-subtle">
                                <x-ui.heading :level="4" size="preamble">Media Card with Left Image</x-ui.heading>
                                <p class="text-secondary ">Default unboxed card with rounded image. The image adapts to its natural size.</p>
                            </div>
                        </x-content.media>
                    </x-organizers.grid-column>

                    <x-organizers.grid-column>
                        <x-content.media image-direction="right">
                            <x-slot name="image">
                                <img src="https://picsum.photos/300/300?random=8" alt="Media image" class="w-full h-auto rounded-large" />
                            </x-slot>
                            <div class="space-y-subtle">
                                <x-ui.heading :level="4" size="preamble">Media Card with Right Image</x-ui.heading>
                                <p class="text-secondary ">Unboxed card with image on the right side. The image direction prop controls the layout.</p>
                            </div>
                        </x-content.media>
                    </x-organizers.grid-column>
                </x-organizers.grid>
            </div>

            <!-- Theme Colors -->
            <div class="space-y-relaxed">
                <div class="space-y-default">
                    <x-ui.heading :level="3" size="heading-sm" id="media-theme-colors">Theme Colors</x-ui.heading>
                    <p class="text-sm text-muted">Media component with different theme color variants.</p>
                </div>

                <x-organizers.grid cols="1" cols-md="2" gap="default">
                    <x-organizers.grid-column>
                        <x-content.media theme-color="primary">
                            <x-slot name="image">
                                <img src="https://picsum.photos/300/300?random=9" alt="Media image" class="w-full h-full object-cover" />
                            </x-slot>
                            <div class="space-y-subtle">
                                <x-ui.heading :level="4" size="preamble">Primary Media Card</x-ui.heading>
                                <p class="text-secondary ">Media card with primary theme color background.</p>
                            </div>
                        </x-content.media>
                    </x-organizers.grid-column>

                    <x-organizers.grid-column>
                        <x-content.media theme-color="green" image-direction="right">
                            <x-slot name="image">
                                <img src="https://picsum.photos/300/300?random=10" alt="Media image" class="w-full h-full object-cover" />
                            </x-slot>
                            <div class="space-y-subtle">
                                <x-ui.heading :level="4" size="preamble">Green Media Card</x-ui.heading>
                                <p class="text-secondary ">Media card with green theme color background and right image.</p>
                            </div>
                        </x-content.media>
                    </x-organizers.grid-column>

                    <x-organizers.grid-column>
                        <x-content.media theme-color="orange">
                            <x-slot name="image">
                                <img src="https://picsum.photos/300/300?random=11" alt="Media image" class="w-full h-full object-cover" />
                            </x-slot>
                            <div class="space-y-subtle">
                                <x-ui.heading :level="4" size="preamble">Orange Media Card</x-ui.heading>
                                <p class="text-secondary ">Media card with orange theme color background.</p>
                            </div>
                        </x-content.media>
                    </x-organizers.grid-column>

                    <x-organizers.grid-column>
                        <x-content.media theme-color="default">
                            <x-slot name="image">
                                <img src="https://picsum.photos/300/300?random=11" alt="Media image" class="w-full h-full object-cover" />
                            </x-slot>
                            <div class="space-y-subtle">
                                <x-ui.heading :level="4" size="preamble">Default Media Card</x-ui.heading>
                                <p class="text-secondary ">Media card with default theme color background.</p>
                            </div>
                        </x-content.media>
                    </x-organizers.grid-column>
                </x-organizers.grid>
            </div>

            <!-- Sizes -->
            <div class="space-y-relaxed">
                <div class="space-y-default">
                    <x-ui.heading :level="3" size="heading-sm" id="media-sizes">Sizes</x-ui.heading>
                    <p class="text-sm text-muted">Media component with different size variants. Similar sizes are grouped together in a grid.</p>
                </div>

                <!-- Extra Small Size -->
                <div class="space-y-default">
                    <x-ui.heading :level="4" size="preamble">Extra Small (XS)</x-ui.heading>
                    <x-organizers.grid cols="1" cols-md="2" cols-lg="3" gap="relaxed">
                        <x-organizers.grid-column>
                            <x-content.media size="xs">
                                <x-slot name="image">
                                    <img src="https://picsum.photos/200/200?random=12" alt="Media image" class="w-full h-auto rounded-large" />
                                </x-slot>
                                <div class="space-y-subtle">
                                    <x-ui.heading :level="5" size="heading-sm">Extra Small Media Card</x-ui.heading>
                                    <p class="text-secondary text-xs">Extra small size with minimal padding.</p>
                                </div>
                            </x-content.media>
                        </x-organizers.grid-column>
                        <x-organizers.grid-column>
                            <x-content.media size="xs" theme-color="primary">
                                <x-slot name="image">
                                    <img src="https://picsum.photos/200/200?random=13" alt="Media image" class="w-full h-full object-cover" />
                                </x-slot>
                                <div class="space-y-subtle">
                                    <x-ui.heading :level="5" size="heading-sm">Primary XS Card</x-ui.heading>
                                    <p class="text-secondary text-xs">With primary theme color.</p>
                                </div>
                            </x-content.media>
                        </x-organizers.grid-column>
                        <x-organizers.grid-column>
                            <x-content.media size="xs" image-direction="right">
                                <x-slot name="image">
                                    <img src="https://picsum.photos/200/200?random=14" alt="Media image" class="w-full h-auto rounded-large" />
                                </x-slot>
                                <div class="space-y-subtle">
                                    <x-ui.heading :level="5" size="heading-sm">Right Image XS</x-ui.heading>
                                    <p class="text-secondary text-xs">Image on the right side.</p>
                                </div>
                            </x-content.media>
                        </x-organizers.grid-column>
                    </x-organizers.grid>
                </div>

                <!-- Small Size -->
                <div class="space-y-default">
                    <x-ui.heading :level="4" size="preamble">Small (SM)</x-ui.heading>
                    <x-organizers.grid cols="1" cols-md="2" cols-lg="3" gap="relaxed">
                        <x-organizers.grid-column>
                            <x-content.media size="sm">
                                <x-slot name="image">
                                    <img src="https://picsum.photos/250/250?random=15" alt="Media image" class="w-full h-auto rounded-large" />
                                </x-slot>
                                <div class="space-y-subtle">
                                    <x-ui.heading :level="5" size="body">Small Media Card</x-ui.heading>
                                    <p class="text-secondary text-sm">Small size with compact padding.</p>
                                </div>
                            </x-content.media>
                        </x-organizers.grid-column>
                        <x-organizers.grid-column>
                            <x-content.media size="sm" theme-color="green">
                                <x-slot name="image">
                                    <img src="https://picsum.photos/250/250?random=16" alt="Media image" class="w-full h-full object-cover" />
                                </x-slot>
                                <div class="space-y-subtle">
                                    <x-ui.heading :level="5" size="body">Green SM Card</x-ui.heading>
                                    <p class="text-secondary text-sm">With green theme color.</p>
                                </div>
                            </x-content.media>
                        </x-organizers.grid-column>
                        <x-organizers.grid-column>
                            <x-content.media size="sm" image-direction="right">
                                <x-slot name="image">
                                    <img src="https://picsum.photos/250/250?random=17" alt="Media image" class="w-full h-auto rounded-large" />
                                </x-slot>
                                <div class="space-y-subtle">
                                    <x-ui.heading :level="5" size="body">Right Image SM</x-ui.heading>
                                    <p class="text-secondary text-sm">Image on the right side.</p>
                                </div>
                            </x-content.media>
                        </x-organizers.grid-column>
                    </x-organizers.grid>
                </div>

                <!-- Medium Size -->
                <div class="space-y-default">
                    <x-ui.heading :level="4" size="preamble">Medium (MD) - Default</x-ui.heading>
                    <x-organizers.grid cols="1" cols-md="2" gap="default">
                        <x-organizers.grid-column>
                            <x-content.media size="md">
                                <x-slot name="image">
                                    <img src="https://picsum.photos/300/300?random=18" alt="Media image" class="w-full h-auto rounded-large" />
                                </x-slot>
                                <div class="space-y-subtle">
                                    <x-ui.heading :level="4" size="preamble">Medium Media Card</x-ui.heading>
                                    <p class="text-secondary">Medium size with standard padding. This is the default size.</p>
                                </div>
                            </x-content.media>
                        </x-organizers.grid-column>
                        <x-organizers.grid-column>
                            <x-content.media size="md" image-direction="right">
                                <x-slot name="image">
                                    <img src="https://picsum.photos/300/300?random=20" alt="Media image" class="w-full h-auto rounded-large" />
                                </x-slot>
                                <div class="space-y-subtle">
                                    <x-ui.heading :level="4" size="preamble">Right Image MD</x-ui.heading>
                                    <p class="text-secondary ">Image on the right side with default size.</p>
                                </div>
                            </x-content.media>
                        </x-organizers.grid-column>
                    </x-organizers.grid>
                    <x-organizers.grid cols="1" cols-md="2" gap="default">
                        <x-organizers.grid-column>
                            <x-content.media size="md" theme-color="orange">
                                <x-slot name="image">
                                    <img src="https://picsum.photos/300/300?random=19" alt="Media image" class="w-full h-full object-cover" />
                                </x-slot>
                                <div class="space-y-subtle">
                                    <x-ui.heading :level="4" size="preamble">Orange MD Card</x-ui.heading>
                                    <p class="text-secondary ">With orange theme color background.</p>
                                </div>
                            </x-content.media>
                        </x-organizers.grid-column>
                        <x-organizers.grid-column>
                            <x-content.media size="md" theme-color="orange" image-direction="right">
                                <x-slot name="image">
                                    <img src="https://picsum.photos/300/300?random=21" alt="Media image" class="w-full h-full object-cover" />
                                </x-slot>
                                <div class="space-y-subtle">
                                    <x-ui.heading :level="4" size="preamble">Orange MD Right Image</x-ui.heading>
                                    <p class="text-secondary ">Orange themed with right image direction.</p>
                                </div>
                            </x-content.media>
                        </x-organizers.grid-column>
                    </x-organizers.grid>
                </div>

                <!-- Large Size -->
                <div class="space-y-default">
                    <x-ui.heading :level="4" size="preamble">Large (LG)</x-ui.heading>
                    <x-organizers.grid cols="1" cols-md="2" gap="default">
                        <x-organizers.grid-column>
                            <x-content.media size="lg">
                                <x-slot name="image">
                                    <img src="https://picsum.photos/350/350?random=21" alt="Media image" class="w-full h-auto rounded-large" />
                                </x-slot>
                                <div class="space-y-subtle">
                                    <x-ui.heading :level="4" size="heading-sm">Large Media Card</x-ui.heading>
                                    <p class="text-secondary  text-lg">Large size with generous padding and larger text.</p>
                                </div>
                            </x-content.media>
                        </x-organizers.grid-column>
                        <x-organizers.grid-column>
                            <x-content.media size="lg" image-direction="right">
                                <x-slot name="image">
                                    <img src="https://picsum.photos/350/350?random=22" alt="Media image" class="w-full h-auto rounded-large" />
                                </x-slot>
                                <div class="space-y-subtle">
                                    <x-ui.heading :level="4" size="heading-sm">Large Media Right Image</x-ui.heading>
                                    <p class="text-secondary  text-lg">Large size with right image direction.</p>
                                </div>
                            </x-content.media>
                        </x-organizers.grid-column>
                    </x-organizers.grid>
                    <x-organizers.grid cols="1" cols-md="2" gap="default">
                        <x-organizers.grid-column>
                            <x-content.media size="lg" theme-color="blue">
                                <x-slot name="image">
                                    <img src="https://picsum.photos/350/350?random=24" alt="Media image" class="w-full h-full object-cover" />
                                </x-slot>
                                <div class="space-y-subtle">
                                    <x-ui.heading :level="4" size="heading-sm">Blue LG Card</x-ui.heading>
                                    <p class="text-secondary  text-lg">With blue theme color and larger text.</p>
                                </div>
                            </x-content.media>
                        </x-organizers.grid-column>
                        <x-organizers.grid-column>
                            <x-content.media size="lg" theme-color="blue" image-direction="right">
                                <x-slot name="image">
                                    <img src="https://picsum.photos/350/350?random=26" alt="Media image" class="w-full h-full object-cover" />
                                </x-slot>
                                <div class="space-y-subtle">
                                    <x-ui.heading :level="4" size="heading-sm">Blue LG Right Image</x-ui.heading>
                                    <p class="text-secondary  text-lg">Blue themed large size with right image direction.</p>
                                </div>
                            </x-content.media>
                        </x-organizers.grid-column>
                    </x-organizers.grid>
                </div>

            </div>

            <!-- Alignment -->
            <div class="space-y-relaxed">
                <div class="space-y-default">
                    <x-ui.heading :level="3" size="heading-sm" id="media-alignment">Alignment</x-ui.heading>
                    <p class="text-sm text-muted">Media component with different vertical alignment options.</p>
                </div>

                <x-organizers.grid cols="1" cols-md="3" gap="default">
                    <x-organizers.grid-column>
                        <x-content.media alignment="start">
                            <x-slot name="image">
                                <img src="https://picsum.photos/300/300?random=17" alt="Media image" class="w-full h-auto rounded-large" />
                            </x-slot>
                            <div class="space-y-subtle">
                                <x-ui.heading :level="4" size="preamble">Start Alignment</x-ui.heading>
                                <p class="text-secondary ">Content aligned to the start (top). This is the default alignment.</p>
                            </div>
                        </x-content.media>
                    </x-organizers.grid-column>

                    <x-organizers.grid-column>
                        <x-content.media alignment="center">
                            <x-slot name="image">
                                <img src="https://picsum.photos/300/300?random=18" alt="Media image" class="w-full h-auto rounded-large" />
                            </x-slot>
                            <div class="space-y-subtle">
                                <x-ui.heading :level="4" size="preamble">Center Alignment</x-ui.heading>
                                <p class="text-secondary ">Content aligned to the center vertically.</p>
                            </div>
                        </x-content.media>
                    </x-organizers.grid-column>

                    <x-organizers.grid-column>
                        <x-content.media alignment="end">
                            <x-slot name="image">
                                <img src="https://picsum.photos/300/300?random=19" alt="Media image" class="w-full h-auto rounded-large" />
                            </x-slot>
                            <div class="space-y-subtle">
                                <x-ui.heading :level="4" size="preamble">End Alignment</x-ui.heading>
                                <p class="text-secondary ">Content aligned to the end (bottom).</p>
                            </div>
                        </x-content.media>
                    </x-organizers.grid-column>
                </x-organizers.grid>
            </div>

            <!-- Stretch Example -->
            <div class="space-y-relaxed">
                <div class="space-y-default">
                    <x-ui.heading :level="3" size="heading-sm" id="media-stretch-in-columns">Stretch in Columns</x-ui.heading>
                    <p class="text-sm text-muted">Media cards with stretch prop set to true will fill the full height in column layouts.</p>
                </div>

                <x-organizers.grid cols="1" cols-md="2" gap="default">
                    <x-organizers.grid-column>
                        <x-content.media stretch theme-color="primary">
                            <x-slot name="image">
                                <img src="https://picsum.photos/300/300?random=20" alt="Media image" class="w-full h-full object-cover" />
                            </x-slot>
                            <div class="space-y-subtle">
                                <x-ui.heading :level="4" size="body">Stretched Media Card</x-ui.heading>
                                <p class="text-secondary ">This media card has the stretch prop enabled, so it will fill the full height of its container.</p>
                            </div>
                        </x-content.media>
                    </x-organizers.grid-column>

                    <x-organizers.grid-column>
                        <x-content.media stretch theme-color="green" image-direction="right">
                            <x-slot name="image">
                                <img src="https://picsum.photos/300/300?random=21" alt="Media image" class="w-full h-full object-cover" />
                            </x-slot>
                            <div class="space-y-subtle">
                                <x-ui.heading :level="4" size="body">Stretched Green Media</x-ui.heading>
                                <p class="text-secondary ">This media card also stretches to match the height of the tallest card in the row. Both cards have the same height.</p>
                            </div>
                        </x-content.media>
                    </x-organizers.grid-column>
                </x-organizers.grid>
            </div>

            <!-- Stretched Link Examples -->
            <div class="space-y-relaxed">
                <div class="space-y-default">
                    <x-ui.heading :level="3" size="heading-sm" id="media-stretched-links">Stretched Links</x-ui.heading>
                    <p class="text-sm text-muted">Media components can have stretched links via the after slot, or buttons/links in slots can be stretched.</p>
                </div>

                <x-organizers.grid cols="1" cols-md="2" cols-lg="3" gap="default">
                    <x-organizers.grid-column>
                        <x-content.media size="sm" clickable>
                            <x-slot name="image">
                                <img src="https://picsum.photos/300/300?random=46" alt="Media image" class="w-full h-auto rounded-large" />
                            </x-slot>
                            <div class="space-y-subtle">
                                <x-ui.heading :level="4" size="body">Media with Stretched Link</x-ui.heading>
                                <p class="text-secondary ">This media component has a stretched link via the after slot that covers the entire component.</p>
                            </div>
                            <x-slot name="after">
                                <a href="https://example.com" class="absolute inset-0" aria-label="View media"></a>
                            </x-slot>
                        </x-content.media>
                    </x-organizers.grid-column>

                    <x-organizers.grid-column>
                        <x-content.media size="sm" clickable>
                            <x-slot name="image">
                                <img src="https://picsum.photos/300/300?random=47" alt="Media image" class="w-full h-auto rounded-large" />
                            </x-slot>
                            <div class="space-y-subtle">
                                <x-ui.heading :level="4" size="body">Stretched Link Example</x-ui.heading>
                                <p class="text-secondary ">Another media component with stretched link overlay covering the entire component.</p>
                            </div>
                            <x-slot name="after">
                                <a href="https://example.com" class="absolute inset-0" aria-label="View media"></a>
                            </x-slot>
                        </x-content.media>
                    </x-organizers.grid-column>

                    <x-organizers.grid-column>
                        <x-content.media size="sm" clickable>
                            <x-slot name="image">
                                <img src="https://picsum.photos/300/300?random=48" alt="Media image" class="w-full h-auto rounded-large" />
                            </x-slot>
                            <div class="space-y-subtle">
                                <x-ui.heading :level="4" size="body">Link Overlay Media</x-ui.heading>
                                <p class="text-secondary ">Third example of media component with stretched link via after slot.</p>
                            </div>
                            <x-slot name="after">
                                <a href="https://example.com" class="absolute inset-0" aria-label="View media"></a>
                            </x-slot>
                        </x-content.media>
                    </x-organizers.grid-column>
                </x-organizers.grid>

                <x-organizers.grid cols="1" cols-md="2" cols-lg="3" gap="default">
                    <x-organizers.grid-column>
                        <x-content.media size="sm" clickable theme-color="primary">
                            <x-slot name="image">
                                <img src="https://picsum.photos/300/300?random=49" alt="Media image" class="w-full h-full object-cover" />
                            </x-slot>
                            <div class="space-y-subtle">
                                <x-ui.heading :level="4" size="body">Primary with Link</x-ui.heading>
                                <p class="text-secondary ">Media with primary theme color and stretched link overlay.</p>
                            </div>
                            <x-slot name="after">
                                <a href="https://example.com" class="absolute inset-0" aria-label="View media"></a>
                            </x-slot>
                        </x-content.media>
                    </x-organizers.grid-column>

                    <x-organizers.grid-column>
                        <x-content.media size="sm" clickable theme-color="primary">
                            <x-slot name="image">
                                <img src="https://picsum.photos/300/300?random=50" alt="Media image" class="w-full h-full object-cover" />
                            </x-slot>
                            <div class="space-y-subtle">
                                <x-ui.heading :level="4" size="body">Primary Link Media</x-ui.heading>
                                <p class="text-secondary ">Another primary themed media component with stretched link.</p>
                            </div>
                            <x-slot name="after">
                                <a href="https://example.com" class="absolute inset-0" aria-label="View media"></a>
                            </x-slot>
                        </x-content.media>
                    </x-organizers.grid-column>

                    <x-organizers.grid-column>
                        <x-content.media size="sm" clickable theme-color="primary">
                            <x-slot name="image">
                                <img src="https://picsum.photos/300/300?random=51" alt="Media image" class="w-full h-full object-cover" />
                            </x-slot>
                            <div class="space-y-subtle">
                                <x-ui.heading :level="4" size="body">Primary Stretched Link</x-ui.heading>
                                <p class="text-secondary ">Third primary themed media component with stretched link example.</p>
                            </div>
                            <x-slot name="after">
                                <a href="https://example.com" class="absolute inset-0" aria-label="View media"></a>
                            </x-slot>
                        </x-content.media>
                    </x-organizers.grid-column>
                </x-organizers.grid>

                <div class="space-y-default">
                    <x-ui.heading :level="4" size="preamble">Title as Stretched Link</x-ui.heading>
                    <p class="text-sm text-muted">Example where the title itself is the stretched link.</p>
                    <x-organizers.grid cols="1" cols-md="2" cols-lg="3" gap="default">
                        <x-organizers.grid-column>
                            <x-content.media size="sm" clickable>
                                <x-slot name="image">
                                    <img src="https://picsum.photos/300/300?random=52" alt="Media image" class="w-full h-auto rounded-large" />
                                </x-slot>
                                <div class="space-y-subtle">
                                    <x-ui.heading :level="4" size="body"><a href="https://example.com" class="after:absolute after:inset-0 after:z-30" aria-label="View media">Media Title as Link</a></x-ui.heading>
                                    <p class="text-secondary ">This media component has a stretched link making the entire component clickable.</p>
                                </div>
                            </x-content.media>
                        </x-organizers.grid-column>

                        <x-organizers.grid-column>
                            <x-content.media size="sm" clickable theme-color="primary">
                                <x-slot name="image">
                                    <img src="https://picsum.photos/300/300?random=53" alt="Media image" class="w-full h-full object-cover" />
                                </x-slot>
                                <div class="space-y-subtle">
                                    <x-ui.heading :level="4" size="body"><a href="https://example.com" class="after:absolute after:inset-0 after:z-30" aria-label="View media">Primary Title Link</a></x-ui.heading>
                                    <p class="text-secondary ">Primary themed media with title as stretched link.</p>
                                </div>
                            </x-content.media>
                        </x-organizers.grid-column>

                        <x-organizers.grid-column>
                            <x-content.media size="sm" clickable theme-color="green">
                                <x-slot name="image">
                                    <img src="https://picsum.photos/300/300?random=54" alt="Media image" class="w-full h-full object-cover" />
                                </x-slot>
                                <div class="space-y-subtle">
                                    <x-ui.heading :level="4" size="body"><a href="https://example.com" class="after:absolute after:inset-0 after:z-30" aria-label="View media">Green Title Link</a></x-ui.heading>
                                    <p class="text-secondary ">Green themed media with title as stretched link.</p>
                                </div>
                            </x-content.media>
                        </x-organizers.grid-column>
                    </x-organizers.grid>
                </div>
            </div>
