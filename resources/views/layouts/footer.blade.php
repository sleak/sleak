<x-organizers.container size="wide">
    <x-organizers.section element="footer" size="lg" theme-color="gray" class="rounded-large my-6" content-width="">
        <x-organizers.container size="content">
            <x-organizers.grid gap="default" gap-lg="large">
                <x-organizers.grid-column size="12" size-lg="3">
                    @if ($siteName)
                        <a href="{{ home_url('/') }}" class="inline-block" aria-label="{!! $siteName !!}">
                            @svg('logotypes.sleak', 'h-8 w-auto')
                        </a>
                    @endif

                    @if ($siteDescription)
                        <p class="text-interface leading-6 text-secondary">
                            {!! $siteDescription !!}
                        </p>
                    @endif

                    <x-ui.theme-switcher track="page" />
                </x-organizers.grid-column>

                @foreach ([
                    ['sm' => '6', 'md' => '3', 'lg' => '2'],
                    ['sm' => '6', 'md' => '3', 'lg' => '2'],
                    ['sm' => '6', 'md' => '3', 'lg' => '2'],
                    ['sm' => '6', 'md' => '3', 'lg' => '3'],
                ] as $index => $span)
                    <x-organizers.grid-column size="12" :size-sm="$span['sm']" :size-md="$span['md']" :size-lg="$span['lg']">
                        @php($column = $footerColumns[$index] ?? ['heading' => '', 'items' => []])

                        @if ($column['heading'])
                            <x-ui.heading :level="3" size="heading-sm" class="text-primary">
                                {{ $column['heading'] }}
                            </x-ui.heading>
                        @endif

                        @if ($column['items'])
                            <ul @class(['flex flex-col gap-compact', 'mt-default' => $column['heading']])>
                                @foreach ($column['items'] as $menuItem)
                                    <li>
                                        <x-ui.link size="sm" arrow="right" :link="['href' => $menuItem->url, 'title' => $menuItem->title, 'target' => $menuItem->target, 'rel' => $menuItem->xfn]">
                                            {{ $menuItem->label }}
                                        </x-ui.link>
                                    </li>
                                @endforeach
                            </ul>
                        @endif
                    </x-organizers.grid-column>
                @endforeach
            </x-organizers.grid>

            <div class="mt-12 border-t border-border-subtle contrast-more:border-contrast pt-8">
                <p class="text-caption leading-5 text-muted text-center">
                    &copy; {{ date('Y') }} {!! $siteName !!}. {!! __('All rights reserved.', 'sleak') !!}
                </p>
            </div>
        </x-organizers.container>
    </x-organizers.section>
</x-organizers.container>
