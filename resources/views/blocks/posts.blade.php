@unless ($block->preview)
    <div {{ $attributes }}>
@endunless

@query($query_args)

@noposts($query)
    @if ($block->preview)
        <p>{{ __('Configure the posts block...', 'sleak') }}</p>
    @endif
@endnoposts

<div class="flex gap-4 md:gap-6 items-end mb-5">
    <InnerBlocks template="{{ $block->template }}" templateLock="insert" class="space-y-2 flex-1" />

    <div class="hidden md:!inline-flex ml-auto">
        <x-ui.button :link="['href' => '#']" theme-color="primary" arrow>
            {{ __('Read more', 'sleak') }}
        </x-ui.button>
    </div>
</div>

@if ($appearance === 'grid')
    <x-organizers.grid element="ul" cols="1" cols-sm="2" cols-lg="3" gap="4" gap-lg="6">
        @posts
            @includeFirst(['partials.post-types.content-' . get_post_type(), 'partials.post-types.content'], ['element' => 'li'])
        @endposts
    </x-organizers.grid>
@elseif ($appearance === 'carousel')
    <x-organizers.carousel element="ul" :options="['loop' => false, 'align' => 'start']" :md="['slidesToScroll' => 2]" :lg="['slidesToScroll' => 3]">
        @posts
            <x-organizers.carousel-slide element="li" size="offset-100" size-md="offset-50" size-lg="33">
                @includeFirst(['partials.post-types.content-' . get_post_type(), 'partials.post-types.content'])
            </x-organizers.carousel-slide>
        @endposts
    </x-organizers.carousel>
@endif

@unless ($block->preview)
    </div>
@endunless
