<div class="sticky top-26 hidden lg:block">
    <div class="space-y-default">
        @if ($title)
            <x-ui.heading level="3" size="heading-sm" class="ml-2 text-muted">
                {!! $title !!}
            </x-ui.heading>
        @endif

        <div class="p-4 rounded-large border border-border-subtle contrast-more:border-contrast">
            @if (! empty($items))
                <nav {!! $attributes->merge($attr) !!} id="on-page-navigation">
                    <div class="progress-track">
                        <div class="progress-handle"></div>
                    </div>

                    <ul role="list" class="flex flex-col space-y-subtle">
                        @foreach ($items as $item)
                            <li class="{{ $item->wrapperClasses }}">
                                <a {!! $item->linkAttributesHtml ?? '' !!}>
                                    <span>{!! $item->label ?? $item->title ?? '' !!}</span>
                                </a>
                            </li>
                        @endforeach
                    </ul>
                </nav>
            @else
                <x-ui.alert>
                    {{ __('This page does not currently have a table of contents', 'sleak') }}
                </x-ui.alert>
            @endif
        </div>
    </div>
</div>

<x-ui.offcanvas position="end" size="md" :title="__('Table of contents', 'sleak')" data-ref="offcanvas-table-of-contents">
    @if (! empty($items))
        <nav {!! $attributes->merge($attr) !!} id="on-page-navigation">
            <div class="progress-track">
                <div class="progress-handle"></div>
            </div>

            <ul role="list" class="flex flex-col space-y-subtle">
                @foreach ($items as $item)
                    <li class="{{ $item->wrapperClasses }}">
                        <a {!! $item->linkAttributesHtml ?? '' !!}>
                            <span>{!! $item->label ?? $item->title ?? '' !!}</span>
                        </a>
                    </li>
                @endforeach
            </ul>
        </nav>
    @else
        <x-ui.alert>
            {{ __('This page does not currently have a table of contents', 'sleak') }}
        </x-ui.alert>
    @endif
</x-ui.offcanvas>
