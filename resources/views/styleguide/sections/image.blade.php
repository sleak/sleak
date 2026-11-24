            <!-- Image Component -->
            <div class="space-y-relaxed">
                <div class="space-y-default">
                    <x-ui.heading :level="3" size="heading-sm" id="image-images">Images</x-ui.heading>
                    <p class="text-sm text-muted">The Image component supports focal point, aspect ratios, captions, links, and rounded corners. Use with attachment ID or URL.</p>
                </div>

                <x-organizers.grid cols="1" cols-md="2" cols-lg="4" gap="relaxed">
                    <div class="space-y-compact">
                        <x-ui.heading :level="4" size="preamble">By URL (16:9)</x-ui.heading>
                        <x-content.image
                            url="https://picsum.photos/id/237/800/600"
                            alt="Placeholder image"
                            aspect-ratio="16/9"
                            figure-class="w-full"
                        />
                    </div>
                    
                    <div class="space-y-compact">
                        <x-ui.heading :level="4" size="preamble">Square with caption</x-ui.heading>
                        <x-content.image
                            url="https://picsum.photos/id/1015/800/800"
                            alt="Placeholder image"
                            aspect-ratio="1"
                            caption="A sample caption for the image."
                            figure-class="w-full"
                        />
                    </div>

                    <div class="space-y-compact">
                        <x-ui.heading :level="4" size="preamble">Rounded</x-ui.heading>
                        <x-content.image
                            url="https://picsum.photos/id/1025/800/600"
                            alt="Placeholder image"
                            aspect-ratio="3/2"
                            :rounded="true"
                            figure-class="w-full"
                        />
                    </div>

                    <div class="space-y-compact">
                        <x-ui.heading :level="4" size="preamble">Portrait with link</x-ui.heading>
                        <x-content.image
                            url="https://picsum.photos/id/26/600/800"
                            alt="Placeholder image"
                            aspect-ratio="3/4"
                            :link="['href' => 'https://picsum.photos', 'target' => '_blank']"
                            figure-class="w-full"
                        />
                    </div>
                </x-organizers.grid>
            </div>

            <!-- Image Slider -->
            <div class="space-y-relaxed">
                <div class="space-y-default">
                    <x-ui.heading :level="3" size="heading-sm" id="image-image-slider">Image Slider</x-ui.heading>
                    <p class="text-sm text-muted">Image slider with fade transition, lightbox support, and progress bar. Uses Embla Carousel and lightgallery.</p>
                </div>

                <x-organizers.grid cols="1" cols-lg="3" gap="relaxed">
                    <div class="space-y-compact">
                        <x-ui.heading :level="4" size="preamble">Landscape</x-ui.heading>
                        <x-content.image-slider
                            :images="[
                                ['src' => 'https://picsum.photos/id/1/800/600', 'full_src' => 'https://picsum.photos/id/1/1920/1280', 'alt' => 'Placeholder image 1'],
                                ['src' => 'https://picsum.photos/id/10/800/600', 'full_src' => 'https://picsum.photos/id/10/1920/1280', 'alt' => 'Placeholder image 2'],
                                ['src' => 'https://picsum.photos/id/15/800/600', 'full_src' => 'https://picsum.photos/id/15/1920/1280', 'alt' => 'Placeholder image 3'],
                                ['src' => 'https://picsum.photos/id/20/800/600', 'full_src' => 'https://picsum.photos/id/20/1920/1280', 'alt' => 'Placeholder image 4'],
                                ['src' => 'https://picsum.photos/id/237/800/600', 'full_src' => 'https://picsum.photos/id/237/1920/1280', 'alt' => 'Placeholder image 5'],
                            ]"
                            aspect-ratio="landscape"
                            effect="fade"
                        />
                    </div>

                    <div class="space-y-compact">
                        <x-ui.heading :level="4" size="preamble">Aspect Ratio: Auto</x-ui.heading>
                        <x-content.image-slider
                            :images="[
                                ['src' => 'https://picsum.photos/id/1015/800/600', 'full_src' => 'https://picsum.photos/id/1015/1920/1280', 'alt' => 'Placeholder image 1'],
                                ['src' => 'https://picsum.photos/id/1018/800/400', 'full_src' => 'https://picsum.photos/id/1018/1920/1067', 'alt' => 'Placeholder image 2'],
                                ['src' => 'https://picsum.photos/id/1025/800/1200', 'full_src' => 'https://picsum.photos/id/1025/1920/2880', 'alt' => 'Placeholder image 3'],
                            ]"
                            aspect-ratio="auto"
                            effect="fade"
                        />
                    </div>

                    <div class="space-y-compact">
                        <x-ui.heading :level="4" size="preamble">Pine Needles, slide</x-ui.heading>
                        <x-content.image-slider
                            :images="[
                                ['src' => 'https://picsum.photos/id/26/800/600', 'full_src' => 'https://picsum.photos/id/26/1920/1280', 'alt' => 'Placeholder image 1'],
                                ['src' => 'https://picsum.photos/id/27/800/600', 'full_src' => 'https://picsum.photos/id/27/1920/1280', 'alt' => 'Placeholder image 2'],
                                ['src' => 'https://picsum.photos/id/28/800/600', 'full_src' => 'https://picsum.photos/id/28/1920/1280', 'alt' => 'Placeholder image 3'],
                            ]"
                            aspect-ratio="landscape"
                            effect="slide"
                        />
                    </div>
                </x-organizers.grid>
            </div>
