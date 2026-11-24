
            <!-- Primary Mode (main content with native controls) -->
            <div class="space-y-relaxed">
                <div class="space-y-default">
                    <x-ui.heading :level="3" size="heading-sm" id="video-primary-mode">Primary Mode</x-ui.heading>
                    <p class="text-sm text-muted">Video as main content with native controls. No overlay or custom play button.</p>
                </div>

                <x-organizers.grid cols="1" cols-md="2" gap="default">
                    <x-organizers.grid-column>
                        <div class="space-y-compact">
                            <span class="text-xs font-mono text-muted">MP4 (WordPress media ID)</span>
                            <x-content.video src="https://lorem.video/720p" aspect-ratio="video" poster="https://picsum.photos/800/600?random=116"></x-content.video>
                        </div>
                    </x-organizers.grid-column>

                    <x-organizers.grid-column>
                        <div class="space-y-compact">
                            <span class="text-xs font-mono text-muted">YouTube (video ID)</span>
                            <x-content.video src="dQw4w9WgXcQ" aspect-ratio="video"></x-content.video>
                        </div>
                    </x-organizers.grid-column>
                </x-organizers.grid>
            </div>

            <!-- Background Mode -->
            <div class="space-y-relaxed">
                <div class="space-y-default">
                    <x-ui.heading :level="3" size="heading-sm" id="video-background-mode">Background Mode</x-ui.heading>
                    <p class="text-sm text-muted">Full-bleed video with overlay, slot content, and custom play/pause button.</p>
                </div>

                <x-organizers.grid cols="1" cols-md="2" gap="default">
                    <x-organizers.grid-column>
                        <div class="space-y-compact">
                            <span class="text-xs font-mono text-muted">MP4 with overlay, autoplay</span>
                            <x-content.video src="https://lorem.video/720p" :background="true" overlay="default" aspect-ratio="video" autoplay>
                                <div class="space-y-compact text-center">
                                    <x-ui.heading :level="4" size="heading-md">Background Video</x-ui.heading>
                                    <p>MP4 with overlay and custom play/pause control.</p>
                                </div>
                            </x-content.video>
                        </div>
                    </x-organizers.grid-column>

                    <x-organizers.grid-column>
                        <div class="space-y-compact">
                            <span class="text-xs font-mono text-muted">YouTube with overlay</span>
                            <x-content.video src="dQw4w9WgXcQ" :background="true" overlay="default" aspect-ratio="video">
                                <div class="space-y-compact text-center">
                                    <x-ui.heading :level="4" size="heading-md">YouTube Background</x-ui.heading>
                                    <p>YouTube with overlay and custom play/pause control.</p>
                                </div>
                            </x-content.video>
                        </div>
                    </x-organizers.grid-column>
                </x-organizers.grid>
            </div>

            <!-- Aspect Ratios -->
            <div class="space-y-relaxed">
                <div class="space-y-default">
                    <x-ui.heading :level="3" size="heading-sm" id="video-aspect-ratios">Aspect Ratios</x-ui.heading>
                    <p class="text-sm text-muted">Video component with different aspect ratio variants.</p>
                </div>

                <x-organizers.grid cols="1" cols-md="3" gap="default">
                    <x-organizers.grid-column>
                        <div class="space-y-compact">
                            <span class="text-xs font-mono text-muted">16:9 (video)</span>
                            <x-content.video src="dQw4w9WgXcQ" aspect-ratio="video"></x-content.video>
                        </div>
                    </x-organizers.grid-column>

                    <x-organizers.grid-column>
                        <div class="space-y-compact">
                            <span class="text-xs font-mono text-muted">4:3</span>
                            <x-content.video src="dQw4w9WgXcQ" aspect-ratio="4/3"></x-content.video>
                        </div>
                    </x-organizers.grid-column>

                    <x-organizers.grid-column>
                        <div class="space-y-compact">
                            <span class="text-xs font-mono text-muted">Square</span>
                            <x-content.video src="dQw4w9WgXcQ" aspect-ratio="square"></x-content.video>
                        </div>
                    </x-organizers.grid-column>
                </x-organizers.grid>
            </div>

            <!-- YouTube from URL -->
            <div class="space-y-relaxed">
                <div class="space-y-default">
                    <x-ui.heading :level="3" size="heading-sm" id="video-youtube-from-url">YouTube from URL</x-ui.heading>
                    <p class="text-sm text-muted">YouTube videos can be loaded from full URLs (youtube.com/watch?v=..., youtu.be/...) in addition to the 11-character ID.</p>
                </div>

                <x-organizers.grid cols="1" cols-md="2" gap="default">
                    <x-organizers.grid-column>
                        <div class="space-y-compact">
                            <span class="text-xs font-mono text-muted">src with URL</span>
                            <x-content.video src="https://www.youtube.com/watch?v=dQw4w9WgXcQ" aspect-ratio="video"></x-content.video>
                        </div>
                    </x-organizers.grid-column>

                    <x-organizers.grid-column>
                        <div class="space-y-compact">
                            <span class="text-xs font-mono text-muted">youtu.be short link</span>
                            <x-content.video src="https://youtu.be/dQw4w9WgXcQ" aspect-ratio="video"></x-content.video>
                        </div>
                    </x-organizers.grid-column>
                </x-organizers.grid>
            </div>
