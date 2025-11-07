<x-organizers.container size="7xl">
    <x-organizers.section element="footer" size="lg" theme-color="light" class="rounded-xl my-6" content-width="">
        <x-organizers.container size="6xl">
            <div class="grid grid-cols-1 gap-8 lg:grid-cols-5">
                <div class="lg:col-span-1">
                    @if ($siteName)
                        <a href="{{ home_url('/') }}" class="inline-block">
                            <span class="sr-only">{!! $siteName !!}</span>
                            @svg('resources.images.svg.logotypes.sleak', 'h-8 w-auto')
                        </a>
                    @endif

                    @if ($siteDescription)
                        <p class="mt-4 text-sm leading-6 text-gray-600">
                            {!! $siteDescription !!}
                        </p>
                    @endif
                </div>

                <div>
                    @sidebar('footer-area-1')
                </div>

                <div>
                    @sidebar('footer-area-2')
                </div>

                <div>
                    @sidebar('footer-area-3')
                </div>

                <div>
                    @sidebar('footer-area-4')
                </div>
            </div>

            <div class="mt-12 border-t border-gray-200 contrast-more:border-black pt-8">
                <p class="text-xs leading-5 text-gray-500 text-center">
                    &copy; {{ date('Y') }} {!! $siteName !!}. {!! __('All rights reserved.', 'sleak') !!}
                </p>
            </div>
        </x-organizers.container>
    </x-organizers.section>
</x-organizers.container>
