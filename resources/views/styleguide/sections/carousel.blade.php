
            <!-- Basic Carousel -->
            <div class="space-y-relaxed">
                <div class="space-y-default">
                    <x-ui.heading :level="3" size="heading-sm" id="carousel-basic-carousel">Basic Carousel</x-ui.heading>
                    <p class="text-sm text-muted">Default carousel with arrows and dots navigation.</p>
                </div>

                <x-organizers.carousel :options="['loop' => false, 'align' => 'start']">
                    <x-organizers.carousel-slide :size="100">
                        <div class="relative border-2 border-dashed border-border-default contrast-more:border-contrast rounded-default p-8 text-center">
                            <x-ui.placeholder-pattern />
                            <p class="relative text-muted">Slide 1</p>
                        </div>
                    </x-organizers.carousel-slide>
                    <x-organizers.carousel-slide :size="100">
                        <div class="relative border-2 border-dashed border-border-default contrast-more:border-contrast rounded-default p-8 text-center">
                            <x-ui.placeholder-pattern />
                            <p class="relative text-muted">Slide 2</p>
                        </div>
                    </x-organizers.carousel-slide>
                    <x-organizers.carousel-slide :size="100">
                        <div class="relative border-2 border-dashed border-border-default contrast-more:border-contrast rounded-default p-8 text-center">
                            <x-ui.placeholder-pattern />
                            <p class="relative text-muted">Slide 3</p>
                        </div>
                    </x-organizers.carousel-slide>
                    <x-organizers.carousel-slide :size="100">
                        <div class="relative border-2 border-dashed border-border-default contrast-more:border-contrast rounded-default p-8 text-center">
                            <x-ui.placeholder-pattern />
                            <p class="relative text-muted">Slide 4</p>
                        </div>
                    </x-organizers.carousel-slide>
                </x-organizers.carousel>
            </div>

            <!-- Carousel with Offset (Partial Visibility) -->
            <div class="space-y-relaxed">
                <div class="space-y-default">
                    <x-ui.heading :level="3" size="heading-sm" id="carousel-carousel-with-offset">Carousel with Offset</x-ui.heading>
                    <p class="text-sm text-muted">Carousel with partial visibility of next items using custom slide widths.</p>
                </div>

                <x-organizers.carousel :options="['containScroll' => 'trimSnaps', 'slidesToScroll' => 1, 'align' => 'start']">
                    <x-organizers.carousel-slide size="offset-100">
                        <div class="relative border-2 border-dashed border-border-default contrast-more:border-contrast rounded-default p-8 text-center">
                            <x-ui.placeholder-pattern />
                            <p class="relative text-muted">Slide 1</p>
                        </div>
                    </x-organizers.carousel-slide>
                    <x-organizers.carousel-slide size="offset-100">
                        <div class="relative border-2 border-dashed border-border-default contrast-more:border-contrast rounded-default p-8 text-center">
                            <x-ui.placeholder-pattern />
                            <p class="relative text-muted">Slide 2</p>
                        </div>
                    </x-organizers.carousel-slide>
                    <x-organizers.carousel-slide size="offset-100">
                        <div class="relative border-2 border-dashed border-border-default contrast-more:border-contrast rounded-default p-8 text-center">
                            <x-ui.placeholder-pattern />
                            <p class="relative text-muted">Slide 3</p>
                        </div>
                    </x-organizers.carousel-slide>
                    <x-organizers.carousel-slide size="offset-100">
                        <div class="relative border-2 border-dashed border-border-default contrast-more:border-contrast rounded-default p-8 text-center">
                            <x-ui.placeholder-pattern />
                            <p class="relative text-muted">Slide 4</p>
                        </div>
                    </x-organizers.carousel-slide>
                    <x-organizers.carousel-slide size="offset-100">
                        <div class="relative border-2 border-dashed border-border-default contrast-more:border-contrast rounded-default p-8 text-center">
                            <x-ui.placeholder-pattern />
                            <p class="relative text-muted">Slide 5</p>
                        </div>
                    </x-organizers.carousel-slide>
                </x-organizers.carousel>
            </div>

            <!-- Carousel with Drag Free -->
            <div class="space-y-relaxed">
                <div class="space-y-default">
                    <x-ui.heading :level="3" size="heading-sm" id="carousel-carousel-with-drag-free">Carousel with Drag Free</x-ui.heading>
                    <p class="text-sm text-muted">Carousel with dragFree enabled, showing 3 slides with partial visibility of next items. Users can freely drag without snapping to specific positions.</p>
                </div>

                <x-organizers.carousel :options="['dragFree' => true, 'containScroll' => 'trimSnaps', 'align' => 'start']">
                    <x-organizers.carousel-slide :size="33">
                        <div class="relative border-2 border-dashed border-border-default contrast-more:border-contrast rounded-default px-6 py-12 text-center">
                            <x-ui.placeholder-pattern />
                            <p class="relative text-muted text-sm">Slide 1</p>
                        </div>
                    </x-organizers.carousel-slide>
                    <x-organizers.carousel-slide :size="33">
                        <div class="relative border-2 border-dashed border-border-default contrast-more:border-contrast rounded-default px-6 py-12 text-center">
                            <x-ui.placeholder-pattern />
                            <p class="relative text-muted text-sm">Slide 2</p>
                        </div>
                    </x-organizers.carousel-slide>
                    <x-organizers.carousel-slide :size="33">
                        <div class="relative border-2 border-dashed border-border-default contrast-more:border-contrast rounded-default px-6 py-12 text-center">
                            <x-ui.placeholder-pattern />
                            <p class="relative text-muted text-sm">Slide 3</p>
                        </div>
                    </x-organizers.carousel-slide>
                    <x-organizers.carousel-slide :size="33">
                        <div class="relative border-2 border-dashed border-border-default contrast-more:border-contrast rounded-default px-6 py-12 text-center">
                            <x-ui.placeholder-pattern />
                            <p class="relative text-muted text-sm">Slide 4</p>
                        </div>
                    </x-organizers.carousel-slide>
                    <x-organizers.carousel-slide :size="33">
                        <div class="relative border-2 border-dashed border-border-default contrast-more:border-contrast rounded-default px-6 py-12 text-center">
                            <x-ui.placeholder-pattern />
                            <p class="relative text-muted text-sm">Slide 5</p>
                        </div>
                    </x-organizers.carousel-slide>
                    <x-organizers.carousel-slide :size="33">
                        <div class="relative border-2 border-dashed border-border-default contrast-more:border-contrast rounded-default px-6 py-12 text-center">
                            <x-ui.placeholder-pattern />
                            <p class="relative text-muted text-sm">Slide 6</p>
                        </div>
                    </x-organizers.carousel-slide>
                </x-organizers.carousel>
            </div>

            <!-- Carousel Alignment -->
            <div class="space-y-relaxed">
                <div class="space-y-default">
                    <x-ui.heading :level="3" size="heading-sm" id="carousel-carousel-alignment">Carousel Alignment</x-ui.heading>
                    <p class="text-sm text-muted">Different alignment options for carousel slides.</p>
                </div>

                <div class="space-y-large">
                    <div class="space-y-compact">
                        <x-ui.heading :level="4" size="preamble">Align: Start</x-ui.heading>
                        <x-organizers.carousel :options="['align' => 'start', 'loop' => false]">
                            <x-organizers.carousel-slide :size="80">
                                <div class="relative border-2 border-dashed border-border-default contrast-more:border-contrast rounded-default px-6 py-12 text-center">
                                    <x-ui.placeholder-pattern />
                                    <p class="relative text-muted text-sm">Start aligned slide 1</p>
                                </div>
                            </x-organizers.carousel-slide>
                            <x-organizers.carousel-slide :size="80">
                                <div class="relative border-2 border-dashed border-border-default contrast-more:border-contrast rounded-default px-6 py-12 text-center">
                                    <x-ui.placeholder-pattern />
                                    <p class="relative text-muted text-sm">Start aligned slide 2</p>
                                </div>
                            </x-organizers.carousel-slide>
                            <x-organizers.carousel-slide :size="80">
                                <div class="relative border-2 border-dashed border-border-default contrast-more:border-contrast rounded-default px-6 py-12 text-center">
                                    <x-ui.placeholder-pattern />
                                    <p class="relative text-muted text-sm">Start aligned slide 3</p>
                                </div>
                            </x-organizers.carousel-slide>
                        </x-organizers.carousel>
                    </div>

                    <div class="space-y-compact">
                        <x-ui.heading :level="4" size="preamble">Align: Center</x-ui.heading>
                        <x-organizers.carousel :options="['align' => 'center', 'loop' => false]">
                            <x-organizers.carousel-slide :size="80">
                                <div class="relative border-2 border-dashed border-border-default contrast-more:border-contrast rounded-default px-6 py-12 text-center">
                                    <x-ui.placeholder-pattern />
                                    <p class="relative text-muted text-sm">Center aligned slide 1</p>
                                </div>
                            </x-organizers.carousel-slide>
                            <x-organizers.carousel-slide :size="80">
                                <div class="relative border-2 border-dashed border-border-default contrast-more:border-contrast rounded-default px-6 py-12 text-center">
                                    <x-ui.placeholder-pattern />
                                    <p class="relative text-muted text-sm">Center aligned slide 2</p>
                                </div>
                            </x-organizers.carousel-slide>
                            <x-organizers.carousel-slide :size="80">
                                <div class="relative border-2 border-dashed border-border-default contrast-more:border-contrast rounded-default px-6 py-12 text-center">
                                    <x-ui.placeholder-pattern />
                                    <p class="relative text-muted text-sm">Center aligned slide 3</p>
                                </div>
                            </x-organizers.carousel-slide>
                        </x-organizers.carousel>
                    </div>

                    <div class="space-y-compact">
                        <x-ui.heading :level="4" size="preamble">Align: End</x-ui.heading>
                        <x-organizers.carousel :options="['align' => 'end', 'loop' => false]">
                            <x-organizers.carousel-slide :size="80">
                                <div class="relative border-2 border-dashed border-border-default contrast-more:border-contrast rounded-default px-6 py-12 text-center">
                                    <x-ui.placeholder-pattern />
                                    <p class="relative text-muted text-sm">End aligned slide 1</p>
                                </div>
                            </x-organizers.carousel-slide>
                            <x-organizers.carousel-slide :size="80">
                                <div class="relative border-2 border-dashed border-border-default contrast-more:border-contrast rounded-default px-6 py-12 text-center">
                                    <x-ui.placeholder-pattern />
                                    <p class="relative text-muted text-sm">End aligned slide 2</p>
                                </div>
                            </x-organizers.carousel-slide>
                            <x-organizers.carousel-slide :size="80">
                                <div class="relative border-2 border-dashed border-border-default contrast-more:border-contrast rounded-default px-6 py-12 text-center">
                                    <x-ui.placeholder-pattern />
                                    <p class="relative text-muted text-sm">End aligned slide 3</p>
                                </div>
                            </x-organizers.carousel-slide>
                        </x-organizers.carousel>
                    </div>
                </div>
            </div>

            <!-- Carousel with Arrows Only -->
            <div class="space-y-relaxed">
                <div class="space-y-default">
                    <x-ui.heading :level="3" size="heading-sm" id="carousel-carousel-with-arrows-only">Carousel with Arrows Only</x-ui.heading>
                    <p class="text-sm text-muted">Carousel with navigation arrows but no dot indicators.</p>
                </div>

                <x-organizers.carousel :options="['loop' => false, 'align' => 'start']" :show-dots="false">
                    <x-organizers.carousel-slide :size="100">
                        <div class="relative border-2 border-dashed border-border-default contrast-more:border-contrast rounded-default p-8 text-center">
                            <x-ui.placeholder-pattern />
                            <p class="relative text-muted">Slide 1</p>
                        </div>
                    </x-organizers.carousel-slide>
                    <x-organizers.carousel-slide :size="100">
                        <div class="relative border-2 border-dashed border-border-default contrast-more:border-contrast rounded-default p-8 text-center">
                            <x-ui.placeholder-pattern />
                            <p class="relative text-muted">Slide 2</p>
                        </div>
                    </x-organizers.carousel-slide>
                    <x-organizers.carousel-slide :size="100">
                        <div class="relative border-2 border-dashed border-border-default contrast-more:border-contrast rounded-default p-8 text-center">
                            <x-ui.placeholder-pattern />
                            <p class="relative text-muted">Slide 3</p>
                        </div>
                    </x-organizers.carousel-slide>
                </x-organizers.carousel>
            </div>

            <!-- Carousel with Dots Only -->
            <div class="space-y-relaxed">
                <div class="space-y-default">
                    <x-ui.heading :level="3" size="heading-sm" id="carousel-carousel-with-dots-only">Carousel with Dots Only</x-ui.heading>
                    <p class="text-sm text-muted">Carousel with dot indicators but no navigation arrows.</p>
                </div>

                <x-organizers.carousel :options="['loop' => false, 'align' => 'start']" :show-arrows="false">
                    <x-organizers.carousel-slide :size="100">
                        <div class="relative border-2 border-dashed border-border-default contrast-more:border-contrast rounded-default p-8 text-center">
                            <x-ui.placeholder-pattern />
                            <p class="relative text-muted">Slide 1</p>
                        </div>
                    </x-organizers.carousel-slide>
                    <x-organizers.carousel-slide :size="100">
                        <div class="relative border-2 border-dashed border-border-default contrast-more:border-contrast rounded-default p-8 text-center">
                            <x-ui.placeholder-pattern />
                            <p class="relative text-muted">Slide 2</p>
                        </div>
                    </x-organizers.carousel-slide>
                    <x-organizers.carousel-slide :size="100">
                        <div class="relative border-2 border-dashed border-border-default contrast-more:border-contrast rounded-default p-8 text-center">
                            <x-ui.placeholder-pattern />
                            <p class="relative text-muted">Slide 3</p>
                        </div>
                    </x-organizers.carousel-slide>
                </x-organizers.carousel>
            </div>

            <!-- Carousel with Progress Indicator -->
            <div class="space-y-relaxed">
                <div class="space-y-default">
                    <x-ui.heading :level="3" size="heading-sm" id="carousel-carousel-with-progress-indicator">Carousel with Progress Indicator</x-ui.heading>
                    <p class="text-sm text-muted">Carousel with a progress bar showing scroll progress instead of dots.</p>
                </div>

                <x-organizers.carousel :options="['loop' => false, 'align' => 'start']" :show-dots="false" :show-progress="true">
                    <x-organizers.carousel-slide :size="100">
                        <div class="relative border-2 border-dashed border-border-default contrast-more:border-contrast rounded-default p-8 text-center">
                            <x-ui.placeholder-pattern />
                            <p class="relative text-muted">Slide 1</p>
                        </div>
                    </x-organizers.carousel-slide>
                    <x-organizers.carousel-slide :size="100">
                        <div class="relative border-2 border-dashed border-border-default contrast-more:border-contrast rounded-default p-8 text-center">
                            <x-ui.placeholder-pattern />
                            <p class="relative text-muted">Slide 2</p>
                        </div>
                    </x-organizers.carousel-slide>
                    <x-organizers.carousel-slide :size="100">
                        <div class="relative border-2 border-dashed border-border-default contrast-more:border-contrast rounded-default p-8 text-center">
                            <x-ui.placeholder-pattern />
                            <p class="relative text-muted">Slide 3</p>
                        </div>
                    </x-organizers.carousel-slide>
                    <x-organizers.carousel-slide :size="100">
                        <div class="relative border-2 border-dashed border-border-default contrast-more:border-contrast rounded-default p-8 text-center">
                            <x-ui.placeholder-pattern />
                            <p class="relative text-muted">Slide 4</p>
                        </div>
                    </x-organizers.carousel-slide>
                    <x-organizers.carousel-slide :size="100">
                        <div class="relative border-2 border-dashed border-border-default contrast-more:border-contrast rounded-default p-8 text-center">
                            <x-ui.placeholder-pattern />
                            <p class="relative text-muted">Slide 5</p>
                        </div>
                    </x-organizers.carousel-slide>
                </x-organizers.carousel>
            </div>

            <!-- Carousel with Progress Indicator -->
            <div class="space-y-relaxed">
                <div class="space-y-default">
                    <x-ui.heading :level="3" size="heading-sm" id="carousel-carousel-with-loop-and-progress-indicator">Carousel with Loop and Progress Indicator</x-ui.heading>
                    <p class="text-sm text-muted">Carousel with loop enabled and a progress bar showing scroll progress instead of dots.</p>
                </div>

                <x-organizers.carousel :options="['loop' => true, 'align' => 'start']" :show-dots="false" :show-progress="true">
                    @for($i = 1; $i <= 7; $i++)
                        <x-organizers.carousel-slide :size="25">
                            <div class="relative border-2 border-dashed border-border-default contrast-more:border-contrast rounded-default p-8 text-center">
                                <x-ui.placeholder-pattern />
                                <p class="relative text-muted">Slide {{ $i }}</p>
                            </div>
                        </x-organizers.carousel-slide>
                    @endfor
                </x-organizers.carousel>
            </div>

            <!-- Carousel without Navigation -->
            <div class="space-y-relaxed">
                <div class="space-y-default">
                    <x-ui.heading :level="3" size="heading-sm" id="carousel-carousel-without-navigation">Carousel without Navigation</x-ui.heading>
                    <p class="text-sm text-muted">Carousel with no navigation controls - users can swipe/drag to navigate.</p>
                </div>

                <x-organizers.carousel :options="['loop' => false, 'align' => 'start', 'draggable' => true]" :show-arrows="false" :show-dots="false">
                    <x-organizers.carousel-slide :size="100">
                        <div class="relative border-2 border-dashed border-border-default contrast-more:border-contrast rounded-default p-8 text-center">
                            <x-ui.placeholder-pattern />
                            <p class="relative text-muted">Slide 1</p>
                        </div>
                    </x-organizers.carousel-slide>
                    <x-organizers.carousel-slide :size="100">
                        <div class="relative border-2 border-dashed border-border-default contrast-more:border-contrast rounded-default p-8 text-center">
                            <x-ui.placeholder-pattern />
                            <p class="relative text-muted">Slide 2</p>
                        </div>
                    </x-organizers.carousel-slide>
                    <x-organizers.carousel-slide :size="100">
                        <div class="relative border-2 border-dashed border-border-default contrast-more:border-contrast rounded-default p-8 text-center">
                            <x-ui.placeholder-pattern />
                            <p class="relative text-muted">Slide 3</p>
                        </div>
                    </x-organizers.carousel-slide>
                </x-organizers.carousel>
            </div>

            <!-- Multiple Slides Visible -->
            <div class="space-y-relaxed">
                <div class="space-y-default">
                    <x-ui.heading :level="3" size="heading-sm" id="carousel-multiple-slides-visible">Multiple Slides Visible</x-ui.heading>
                    <p class="text-sm text-muted">Show multiple slides at once by adjusting slide widths. Use slidesToScroll to control how many slides scroll at a time.</p>
                </div>

                <div class="space-y-large">
                    <div class="space-y-compact">
                        <x-ui.heading :level="4" size="preamble">2 Slides Visible, Scroll 1 at a Time</x-ui.heading>
                        <x-organizers.carousel :options="['loop' => false, 'align' => 'start', 'slidesToScroll' => 1]">
                            <x-organizers.carousel-slide :size="50">
                                <div class="relative border-2 border-dashed border-border-default contrast-more:border-contrast rounded-default px-6 py-12 text-center">
                                    <x-ui.placeholder-pattern />
                                    <p class="relative text-muted text-sm">Slide 1</p>
                                </div>
                            </x-organizers.carousel-slide>
                            <x-organizers.carousel-slide :size="50">
                                <div class="relative border-2 border-dashed border-border-default contrast-more:border-contrast rounded-default px-6 py-12 text-center">
                                    <x-ui.placeholder-pattern />
                                    <p class="relative text-muted text-sm">Slide 2</p>
                                </div>
                            </x-organizers.carousel-slide>
                            <x-organizers.carousel-slide :size="50">
                                <div class="relative border-2 border-dashed border-border-default contrast-more:border-contrast rounded-default px-6 py-12 text-center">
                                    <x-ui.placeholder-pattern />
                                    <p class="relative text-muted text-sm">Slide 3</p>
                                </div>
                            </x-organizers.carousel-slide>
                            <x-organizers.carousel-slide :size="50">
                                <div class="relative border-2 border-dashed border-border-default contrast-more:border-contrast rounded-default px-6 py-12 text-center">
                                    <x-ui.placeholder-pattern />
                                    <p class="relative text-muted text-sm">Slide 4</p>
                                </div>
                            </x-organizers.carousel-slide>
                            <x-organizers.carousel-slide :size="50">
                                <div class="relative border-2 border-dashed border-border-default contrast-more:border-contrast rounded-default px-6 py-12 text-center">
                                    <x-ui.placeholder-pattern />
                                    <p class="relative text-muted text-sm">Slide 5</p>
                                </div>
                            </x-organizers.carousel-slide>
                        </x-organizers.carousel>
                    </div>

                    <div class="space-y-compact">
                        <x-ui.heading :level="4" size="preamble">2 Slides Visible, Scroll 2 at a Time</x-ui.heading>
                        <x-organizers.carousel :options="['loop' => false, 'align' => 'start', 'slidesToScroll' => 2]">
                            <x-organizers.carousel-slide :size="50">
                                <div class="relative border-2 border-dashed border-border-default contrast-more:border-contrast rounded-default px-6 py-12 text-center">
                                    <x-ui.placeholder-pattern />
                                    <p class="relative text-muted text-sm">Slide 1</p>
                                </div>
                            </x-organizers.carousel-slide>
                            <x-organizers.carousel-slide :size="50">
                                <div class="relative border-2 border-dashed border-border-default contrast-more:border-contrast rounded-default px-6 py-12 text-center">
                                    <x-ui.placeholder-pattern />
                                    <p class="relative text-muted text-sm">Slide 2</p>
                                </div>
                            </x-organizers.carousel-slide>
                            <x-organizers.carousel-slide :size="50">
                                <div class="relative border-2 border-dashed border-border-default contrast-more:border-contrast rounded-default px-6 py-12 text-center">
                                    <x-ui.placeholder-pattern />
                                    <p class="relative text-muted text-sm">Slide 3</p>
                                </div>
                            </x-organizers.carousel-slide>
                            <x-organizers.carousel-slide :size="50">
                                <div class="relative border-2 border-dashed border-border-default contrast-more:border-contrast rounded-default px-6 py-12 text-center">
                                    <x-ui.placeholder-pattern />
                                    <p class="relative text-muted text-sm">Slide 4</p>
                                </div>
                            </x-organizers.carousel-slide>
                            <x-organizers.carousel-slide :size="50">
                                <div class="relative border-2 border-dashed border-border-default contrast-more:border-contrast rounded-default px-6 py-12 text-center">
                                    <x-ui.placeholder-pattern />
                                    <p class="relative text-muted text-sm">Slide 5</p>
                                </div>
                            </x-organizers.carousel-slide>
                            <x-organizers.carousel-slide :size="50">
                                <div class="relative border-2 border-dashed border-border-default contrast-more:border-contrast rounded-default px-6 py-12 text-center">
                                    <x-ui.placeholder-pattern />
                                    <p class="relative text-muted text-sm">Slide 6</p>
                                </div>
                            </x-organizers.carousel-slide>
                        </x-organizers.carousel>
                    </div>

                    <div class="space-y-compact">
                        <x-ui.heading :level="4" size="preamble">3 Slides Visible, Scroll 1 at a Time</x-ui.heading>
                        <x-organizers.carousel :options="['loop' => false, 'align' => 'start', 'slidesToScroll' => 1]">
                            <x-organizers.carousel-slide :size="33">
                                <div class="relative border-2 border-dashed border-border-default contrast-more:border-contrast rounded-default px-6 py-12 text-center">
                                    <x-ui.placeholder-pattern />
                                    <p class="relative text-muted text-sm">Slide 1</p>
                                </div>
                            </x-organizers.carousel-slide>
                            <x-organizers.carousel-slide :size="33">
                                <div class="relative border-2 border-dashed border-border-default contrast-more:border-contrast rounded-default px-6 py-12 text-center">
                                    <x-ui.placeholder-pattern />
                                    <p class="relative text-muted text-sm">Slide 2</p>
                                </div>
                            </x-organizers.carousel-slide>
                            <x-organizers.carousel-slide :size="33">
                                <div class="relative border-2 border-dashed border-border-default contrast-more:border-contrast rounded-default px-6 py-12 text-center">
                                    <x-ui.placeholder-pattern />
                                    <p class="relative text-muted text-sm">Slide 3</p>
                                </div>
                            </x-organizers.carousel-slide>
                            <x-organizers.carousel-slide :size="33">
                                <div class="relative border-2 border-dashed border-border-default contrast-more:border-contrast rounded-default px-6 py-12 text-center">
                                    <x-ui.placeholder-pattern />
                                    <p class="relative text-muted text-sm">Slide 4</p>
                                </div>
                            </x-organizers.carousel-slide>
                            <x-organizers.carousel-slide :size="33">
                                <div class="relative border-2 border-dashed border-border-default contrast-more:border-contrast rounded-default px-6 py-12 text-center">
                                    <x-ui.placeholder-pattern />
                                    <p class="relative text-muted text-sm">Slide 5</p>
                                </div>
                            </x-organizers.carousel-slide>
                            <x-organizers.carousel-slide :size="33">
                                <div class="relative border-2 border-dashed border-border-default contrast-more:border-contrast rounded-default px-6 py-12 text-center">
                                    <x-ui.placeholder-pattern />
                                    <p class="relative text-muted text-sm">Slide 6</p>
                                </div>
                            </x-organizers.carousel-slide>
                        </x-organizers.carousel>
                    </div>

                    <div class="space-y-compact">
                        <x-ui.heading :level="4" size="preamble">3 Slides Visible, Scroll 3 at a Time</x-ui.heading>
                        <x-organizers.carousel :options="['loop' => false, 'align' => 'start', 'slidesToScroll' => 3]">
                            <x-organizers.carousel-slide :size="33">
                                <div class="relative border-2 border-dashed border-border-default contrast-more:border-contrast rounded-default px-6 py-12 text-center">
                                    <x-ui.placeholder-pattern />
                                    <p class="relative text-muted text-sm">Slide 1</p>
                                </div>
                            </x-organizers.carousel-slide>
                            <x-organizers.carousel-slide :size="33">
                                <div class="relative border-2 border-dashed border-border-default contrast-more:border-contrast rounded-default px-6 py-12 text-center">
                                    <x-ui.placeholder-pattern />
                                    <p class="relative text-muted text-sm">Slide 2</p>
                                </div>
                            </x-organizers.carousel-slide>
                            <x-organizers.carousel-slide :size="33">
                                <div class="relative border-2 border-dashed border-border-default contrast-more:border-contrast rounded-default px-6 py-12 text-center">
                                    <x-ui.placeholder-pattern />
                                    <p class="relative text-muted text-sm">Slide 3</p>
                                </div>
                            </x-organizers.carousel-slide>
                            <x-organizers.carousel-slide :size="33">
                                <div class="relative border-2 border-dashed border-border-default contrast-more:border-contrast rounded-default px-6 py-12 text-center">
                                    <x-ui.placeholder-pattern />
                                    <p class="relative text-muted text-sm">Slide 4</p>
                                </div>
                            </x-organizers.carousel-slide>
                            <x-organizers.carousel-slide :size="33">
                                <div class="relative border-2 border-dashed border-border-default contrast-more:border-contrast rounded-default px-6 py-12 text-center">
                                    <x-ui.placeholder-pattern />
                                    <p class="relative text-muted text-sm">Slide 5</p>
                                </div>
                            </x-organizers.carousel-slide>
                            <x-organizers.carousel-slide :size="33">
                                <div class="relative border-2 border-dashed border-border-default contrast-more:border-contrast rounded-default px-6 py-12 text-center">
                                    <x-ui.placeholder-pattern />
                                    <p class="relative text-muted text-sm">Slide 6</p>
                                </div>
                            </x-organizers.carousel-slide>
                        </x-organizers.carousel>
                    </div>
                </div>
            </div>

            <!-- Carousel with Breakpoints -->
            <div class="space-y-relaxed">
                <div class="space-y-default">
                    <x-ui.heading :level="3" size="heading-sm" id="carousel-carousel-with-breakpoints">Carousel with Breakpoints</x-ui.heading>
                    <p class="text-sm text-muted">Responsive carousel that changes behavior at different screen sizes using Tailwind breakpoints (sm: 640px, md: 768px, lg: 1024px, xl: 1280px).</p>
                </div>

                <div class="space-y-large">
                    <div class="space-y-compact">
                        <x-ui.heading :level="4" size="preamble">Responsive Slides Per View</x-ui.heading>
                        <p class="text-sm text-muted">1 slide on mobile, 2 on tablet (md), 3 on desktop (lg).</p>
                        <x-organizers.carousel 
                            :options="['loop' => false, 'align' => 'start']"
                            :md="['slidesToScroll' => 2]"
                            :lg="['slidesToScroll' => 3]"
                        >
                            <x-organizers.carousel-slide :size="100" :size-md="50" :size-lg="33">
                                <div class="relative border-2 border-dashed border-border-default contrast-more:border-contrast rounded-default px-6 py-12 text-center">
                                    <x-ui.placeholder-pattern />
                                    <p class="relative text-muted text-sm">Slide 1</p>
                                </div>
                            </x-organizers.carousel-slide>
                            <x-organizers.carousel-slide :size="100" :size-md="50" :size-lg="33">
                                <div class="relative border-2 border-dashed border-border-default contrast-more:border-contrast rounded-default px-6 py-12 text-center">
                                    <x-ui.placeholder-pattern />
                                    <p class="relative text-muted text-sm">Slide 2</p>
                                </div>
                            </x-organizers.carousel-slide>
                            <x-organizers.carousel-slide :size="100" :size-md="50" :size-lg="33">
                                <div class="relative border-2 border-dashed border-border-default contrast-more:border-contrast rounded-default px-6 py-12 text-center">
                                    <x-ui.placeholder-pattern />
                                    <p class="relative text-muted text-sm">Slide 3</p>
                                </div>
                            </x-organizers.carousel-slide>
                            <x-organizers.carousel-slide :size="100" :size-md="50" :size-lg="33">
                                <div class="relative border-2 border-dashed border-border-default contrast-more:border-contrast rounded-default px-6 py-12 text-center">
                                    <x-ui.placeholder-pattern />
                                    <p class="relative text-muted text-sm">Slide 4</p>
                                </div>
                            </x-organizers.carousel-slide>
                            <x-organizers.carousel-slide :size="100" :size-md="50" :size-lg="33">
                                <div class="relative border-2 border-dashed border-border-default contrast-more:border-contrast rounded-default px-6 py-12 text-center">
                                    <x-ui.placeholder-pattern />
                                    <p class="relative text-muted text-sm">Slide 5</p>
                                </div>
                            </x-organizers.carousel-slide>
                            <x-organizers.carousel-slide :size="100" :size-md="50" :size-lg="33">
                                <div class="relative border-2 border-dashed border-border-default contrast-more:border-contrast rounded-default px-6 py-12 text-center">
                                    <x-ui.placeholder-pattern />
                                    <p class="relative text-muted text-sm">Slide 6</p>
                                </div>
                            </x-organizers.carousel-slide>
                        </x-organizers.carousel>
                    </div>

                    <div class="space-y-compact">
                        <x-ui.heading :level="4" size="preamble">Responsive Loop Behavior</x-ui.heading>
                        <p class="text-sm text-muted">Loop disabled on mobile, enabled on tablet (md) and up.</p>
                        <x-organizers.carousel 
                            :options="['loop' => false, 'align' => 'start']"
                            :md="['loop' => true]"
                        >
                            <x-organizers.carousel-slide :size="100">
                                <div class="relative border-2 border-dashed border-border-default contrast-more:border-contrast rounded-default p-8 text-center">
                                    <x-ui.placeholder-pattern />
                                    <p class="relative text-muted">Slide 1</p>
                                </div>
                            </x-organizers.carousel-slide>
                            <x-organizers.carousel-slide :size="100">
                                <div class="relative border-2 border-dashed border-border-default contrast-more:border-contrast rounded-default p-8 text-center">
                                    <x-ui.placeholder-pattern />
                                    <p class="relative text-muted">Slide 2</p>
                                </div>
                            </x-organizers.carousel-slide>
                            <x-organizers.carousel-slide :size="100">
                                <div class="relative border-2 border-dashed border-border-default contrast-more:border-contrast rounded-default p-8 text-center">
                                    <x-ui.placeholder-pattern />
                                    <p class="relative text-muted">Slide 3</p>
                                </div>
                            </x-organizers.carousel-slide>
                        </x-organizers.carousel>
                    </div>

                    <div class="space-y-compact">
                        <x-ui.heading :level="4" size="preamble">Responsive Alignment</x-ui.heading>
                        <p class="text-sm text-muted">Start aligned on mobile, center on tablet (md), end on desktop (lg).</p>
                        <x-organizers.carousel 
                            :options="['loop' => false, 'align' => 'start']"
                            :md="['align' => 'center']"
                            :lg="['align' => 'end']"
                        >
                            <x-organizers.carousel-slide :size="80">
                                <div class="relative border-2 border-dashed border-border-default contrast-more:border-contrast rounded-default px-6 py-12 text-center">
                                    <x-ui.placeholder-pattern />
                                    <p class="relative text-muted text-sm">Slide 1</p>
                                </div>
                            </x-organizers.carousel-slide>
                            <x-organizers.carousel-slide :size="80">
                                <div class="relative border-2 border-dashed border-border-default contrast-more:border-contrast rounded-default px-6 py-12 text-center">
                                    <x-ui.placeholder-pattern />
                                    <p class="relative text-muted text-sm">Slide 2</p>
                                </div>
                            </x-organizers.carousel-slide>
                            <x-organizers.carousel-slide :size="80">
                                <div class="relative border-2 border-dashed border-border-default contrast-more:border-contrast rounded-default px-6 py-12 text-center">
                                    <x-ui.placeholder-pattern />
                                    <p class="relative text-muted text-sm">Slide 3</p>
                                </div>
                            </x-organizers.carousel-slide>
                        </x-organizers.carousel>
                    </div>

                    <div class="space-y-compact">
                        <x-ui.heading :level="4" size="preamble">Responsive Slides to Scroll</x-ui.heading>
                        <p class="text-sm text-muted">Scroll 1 at a time on mobile, 2 on tablet (md), 3 on desktop (lg).</p>
                        <x-organizers.carousel 
                            :options="['loop' => false, 'align' => 'start', 'slidesToScroll' => 1]"
                            :md="['slidesToScroll' => 2]"
                            :lg="['slidesToScroll' => 3]"
                        >
                            <x-organizers.carousel-slide :size="100" :size-md="50" :size-lg="33">
                                <div class="relative border-2 border-dashed border-border-default contrast-more:border-contrast rounded-default px-6 py-12 text-center">
                                    <x-ui.placeholder-pattern />
                                    <p class="relative text-muted text-sm">Slide 1</p>
                                </div>
                            </x-organizers.carousel-slide>
                            <x-organizers.carousel-slide :size="100" :size-md="50" :size-lg="33">
                                <div class="relative border-2 border-dashed border-border-default contrast-more:border-contrast rounded-default px-6 py-12 text-center">
                                    <x-ui.placeholder-pattern />
                                    <p class="relative text-muted text-sm">Slide 2</p>
                                </div>
                            </x-organizers.carousel-slide>
                            <x-organizers.carousel-slide :size="100" :size-md="50" :size-lg="33">
                                <div class="relative border-2 border-dashed border-border-default contrast-more:border-contrast rounded-default px-6 py-12 text-center">
                                    <x-ui.placeholder-pattern />
                                    <p class="relative text-muted text-sm">Slide 3</p>
                                </div>
                            </x-organizers.carousel-slide>
                            <x-organizers.carousel-slide :size="100" :size-md="50" :size-lg="33">
                                <div class="relative border-2 border-dashed border-border-default contrast-more:border-contrast rounded-default px-6 py-12 text-center">
                                    <x-ui.placeholder-pattern />
                                    <p class="relative text-muted text-sm">Slide 4</p>
                                </div>
                            </x-organizers.carousel-slide>
                            <x-organizers.carousel-slide :size="100" :size-md="50" :size-lg="33">
                                <div class="relative border-2 border-dashed border-border-default contrast-more:border-contrast rounded-default px-6 py-12 text-center">
                                    <x-ui.placeholder-pattern />
                                    <p class="relative text-muted text-sm">Slide 5</p>
                                </div>
                            </x-organizers.carousel-slide>
                            <x-organizers.carousel-slide :size="100" :size-md="50" :size-lg="33">
                                <div class="relative border-2 border-dashed border-border-default contrast-more:border-contrast rounded-default px-6 py-12 text-center">
                                    <x-ui.placeholder-pattern />
                                    <p class="relative text-muted text-sm">Slide 6</p>
                                </div>
                            </x-organizers.carousel-slide>
                        </x-organizers.carousel>
                    </div>
                </div>
            </div>
