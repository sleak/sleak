
            <div class="space-y-default">
                <x-ui.heading :level="3" size="heading-sm" id="link-basic-usage">Basic Usage</x-ui.heading>
                <div class="flex flex-wrap items-center gap-default">
                    <x-ui.link :link="['href' => '#']">Default Link</x-ui.link>
                    <x-ui.link :link="['href' => '#', 'target' => '_blank']">Opens in New Tab</x-ui.link>
                    <x-ui.link :link="['href' => '#']">Primary Link</x-ui.link>
                    <x-ui.link :link="['href' => '#']">Secondary Link</x-ui.link>
                    <x-ui.link :link="['href' => '#']">Success Link</x-ui.link>
                </div>
            </div>

            <div class="space-y-default">
                <x-ui.heading :level="3" size="heading-sm" id="link-theme-colors">Colors</x-ui.heading>
                <div class="flex flex-wrap items-center gap-default">
                    <x-ui.link color="primary" :link="['href' => '#']">Primary Link</x-ui.link>
                    <x-ui.link color="secondary" :link="['href' => 'https://www.google.com', 'target' => '_blank']">Secondary Link</x-ui.link>
                    <x-ui.link color="success" :link="['href' => '#']">Success Link</x-ui.link>
                    <x-ui.link color="warning" :link="['href' => '#']">Warning Link</x-ui.link>
                    <x-ui.link color="danger" :link="['href' => '#']">Danger Link</x-ui.link>
                </div>
            </div>

            <!-- With Arrow -->
            <div class="space-y-default">
                <x-ui.heading :level="3" size="heading-sm" id="link-with-arrow">With Arrow</x-ui.heading>
                <div class="flex gap-default">
                    <x-ui.link :link="['href' => 'javascript:void(0)']" arrow="right">Learn More</x-ui.link>
                    <x-ui.link :link="['href' => 'https://www.google.com']" arrow="left">Go Back</x-ui.link>
                </div>
            </div>

            <div class="space-y-default">
                <x-ui.heading :level="3" size="heading-sm" id="link-sizes">Sizes</x-ui.heading>
                <div class="space-y-compact">
                    <div class="flex items-center gap-default">
                        <span class="text-sm font-medium text-secondary w-16">XS:</span>
                        <x-ui.link size="xs" :link="['href' => '#']">Extra Small Link</x-ui.link>
                    </div>
                    <div class="flex items-center gap-default">
                        <span class="text-sm font-medium text-secondary w-16">SM:</span>
                        <x-ui.link size="sm" :link="['href' => '#']">Small Link</x-ui.link>
                    </div>
                    <div class="flex items-center gap-default">
                        <span class="text-sm font-medium text-secondary w-16">MD:</span>
                        <x-ui.link :link="['href' => '#']">Medium Link (Default)</x-ui.link>
                    </div>
                    <div class="flex items-center gap-default">
                        <span class="text-sm font-medium text-secondary w-16">LG:</span>
                        <x-ui.link size="lg" :link="['href' => '#']">Large Link</x-ui.link>
                    </div>
                    <div class="flex items-center gap-default">
                        <span class="text-sm font-medium text-secondary w-16">XL:</span>
                        <x-ui.link size="xl" :link="['href' => '#']">Extra Large Link</x-ui.link>
                    </div>
                </div>
            </div>
