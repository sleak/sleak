@props(['breadcrumbs' => [], 'justify' => 'start'])

@if(!empty($breadcrumbs))
    <nav
        {!! $attributes !!}
        @class([
            'flex items-center space-x-subtle overflow-x-auto -mx-1',
            'justify-center' => $justify === 'center',
            'justify-end' => $justify === 'end',
        ])
        aria-label="{!! __('Breadcrumbs', 'sleak') !!}"
    >
        <ol class="flex gap-compact p-1">
            @foreach($breadcrumbs as $index => $breadcrumb)
                <li class="flex items-center [&:not(:first-child)]:before:mr-2 [&:not(:first-child)]:before:text-muted [&:not(:first-child)]:before:content-['/']">
                    @set($hasValidUrl, !empty($breadcrumb['url']) && $breadcrumb['url'] !== '#')
                    @set($isClickable, $hasValidUrl && !$breadcrumb['current'])
                    
                    @if($isClickable)
                        <x-ui.link :link="['href' => $breadcrumb['url']]" class="flex items-center space-x-compact">
                            @if($breadcrumb['icon'])
                                <x-dynamic-component :component="$breadcrumb['icon']" class="w-4 h-4" />
                            @endif

                            <span class="truncate max-w-[200px]">{!! $breadcrumb['label'] !!}</span>
                        </x-ui.link>
                    @else
                        <span class="flex items-center space-x-compact text-primary" @if($breadcrumb['current']) aria-current="page" @endif>
                            @if($breadcrumb['icon'])
                                <x-dynamic-component :component="$breadcrumb['icon']" class="w-4 h-4" />
                            @endif
                            
                            <span class="truncate max-w-[300px]">{!! $breadcrumb['label'] !!}</span>
                        </span>
                    @endif
                </li>
            @endforeach
        </ol>
    </nav>
@endif