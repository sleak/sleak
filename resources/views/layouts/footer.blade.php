<x-organizers.container size="7xl">
    <x-organizers.section element="footer" size="lg" theme-color="light" class="rounded-xl my-6" content-width="">
        <x-organizers.container size="6xl">
            <div class="grid grid-cols-1 gap-8 lg:grid-cols-5">
                <!-- Logo and Description Column -->
                <div class="lg:col-span-1">
                    <a href="{{ home_url('/') }}" class="inline-block">
                        <span class="sr-only">{!! $siteName !!}</span>
                        @svg('resources.images.svg.logotypes.sleak', 'h-8 w-auto')
                    </a>
                    <p class="mt-4 text-sm leading-6 text-gray-600">
                        {!! $siteDescription !!}
                    </p>
                </div>

                <!-- Footer Menu Columns -->
                <div>
                    <h3 class="text-sm font-semibold text-gray-900 mb-4">
                        Product
                    </h3>
                    <ul class="space-y-3">
                        <li><a href="#" class="text-sm text-gray-600 hover:text-primary-600 transition-colors">Features</a></li>
                        <li><a href="#" class="text-sm text-gray-600 hover:text-primary-600 transition-colors">Pricing</a></li>
                        <li><a href="#" class="text-sm text-gray-600 hover:text-primary-600 transition-colors">Integrations</a></li>
                        <li><a href="#" class="text-sm text-gray-600 hover:text-primary-600 transition-colors">API</a></li>
                    </ul>
                </div>

                <div>
                    <h3 class="text-sm font-semibold text-gray-900 mb-4">
                        Company
                    </h3>
                    <ul class="space-y-3">
                        <li><a href="#" class="text-sm text-gray-600 hover:text-primary-600 transition-colors">About</a></li>
                        <li><a href="#" class="text-sm text-gray-600 hover:text-primary-600 transition-colors">Blog</a></li>
                        <li><a href="#" class="text-sm text-gray-600 hover:text-primary-600 transition-colors">Careers</a></li>
                        <li><a href="#" class="text-sm text-gray-600 hover:text-primary-600 transition-colors">Press</a></li>
                    </ul>
                </div>

                <div>
                    <h3 class="text-sm font-semibold text-gray-900 mb-4">
                        Resources
                    </h3>
                    <ul class="space-y-3">
                        <li><a href="#" class="text-sm text-gray-600 hover:text-primary-600 transition-colors">Documentation</a></li>
                        <li><a href="#" class="text-sm text-gray-600 hover:text-primary-600 transition-colors">Guides</a></li>
                        <li><a href="#" class="text-sm text-gray-600 hover:text-primary-600 transition-colors">Help Center</a></li>
                        <li><a href="#" class="text-sm text-gray-600 hover:text-primary-600 transition-colors">Contact</a></li>
                    </ul>
                </div>

                <div>
                    <h3 class="text-sm font-semibold text-gray-900 mb-4">
                        Legal
                    </h3>
                    <ul class="space-y-3">
                        <li><a href="#" class="text-sm text-gray-600 hover:text-primary-600 transition-colors">Privacy</a></li>
                        <li><a href="#" class="text-sm text-gray-600 hover:text-primary-600 transition-colors">Terms</a></li>
                        <li><a href="#" class="text-sm text-gray-600 hover:text-primary-600 transition-colors">Security</a></li>
                        <li><a href="#" class="text-sm text-gray-600 hover:text-primary-600 transition-colors">Cookie Policy</a></li>
                    </ul>
                </div>
            </div>

            <div class="mt-12 border-t border-gray-200 contrast-more:border-black pt-8">
                <p class="text-xs leading-5 text-gray-500">
                    &copy; {{ date('Y') }} {!! $siteName !!}. {!! __('All rights reserved.', 'sleak') !!}
                </p>
            </div>
        </x-organizers.container>
    </x-organizers.section>
</x-organizers.container>
