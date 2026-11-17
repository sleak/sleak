<x-organizers.container size="page">
    <x-organizers.section element="footer" size="lg" theme-color="gray" class="rounded-large my-6" content-width="">
        <x-organizers.container size="content">
            <x-organizers.grid gap="large">
                <x-organizers.grid-column size="12" size-lg="3">
                    @if ($siteName)
                        <a href="{{ home_url('/') }}" class="inline-block" aria-label="{!! $siteName !!}">
                            @svg('logotypes.sleak', 'h-8 w-auto')
                        </a>
                    @endif

                    @if ($siteDescription)
                        <p class="mt-4 text-interface leading-6 text-muted">
                            {!! $siteDescription !!}
                        </p>
                    @endif
                </x-organizers.grid-column>

                <x-organizers.grid-column size="12" size-sm="6" size-md="3" size-lg="2">
                    @sidebar('footer-area-1')
                </x-organizers.grid-column>

                <x-organizers.grid-column size="12" size-sm="6" size-md="3" size-lg="2">
                    @sidebar('footer-area-2')
                </x-organizers.grid-column>

                <x-organizers.grid-column size="12" size-sm="6" size-md="3" size-lg="2">
                    @sidebar('footer-area-3')
                </x-organizers.grid-column>

                <x-organizers.grid-column size="12" size-sm="6" size-md="3" size-lg="3">
                    @sidebar('footer-area-4')
                </x-organizers.grid-column>
            </x-organizers.grid>

            <div class="mt-12 border-t border-border-subtle contrast-more:border-contrast pt-8">
                <p class="text-caption leading-5 text-muted text-center">
                    &copy; {{ date('Y') }} {!! $siteName !!}. {!! __('All rights reserved.', 'sleak') !!}
                </p>
            </div>
        </x-organizers.container>
    </x-organizers.section>
</x-organizers.container>
