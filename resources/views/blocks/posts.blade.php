@unless ($block->preview)
    <div {{ $attributes }}>
@endunless

@query($query_args)

@noposts($query)
    <p>{{ $block->preview ? 'Configure the posts block...' : 'No posts found!' }}</p>
@endnoposts

@if ($appearance === 'grid')
    <x-organizers.grid cols="1" cols-sm="2" cols-lg="3" gap="4" gap-lg="6">
        @posts
            @includeFirst(['partials.post-types.content-' . get_post_type(), 'partials.post-types.content'])
        @endposts
    </x-organizers.grid>
@elseif ($appearance === 'carousel')
    <x-organizers.carousel :options="['loop' => false, 'align' => 'start']" :md="['slidesToScroll' => 2]" :lg="['slidesToScroll' => 3]">
        @posts
            <x-organizers.carousel-slide :size="100" :size-md="50" :size-lg="33">
                @includeFirst(['partials.post-types.content-' . get_post_type(), 'partials.post-types.content'])
            </x-organizers.carousel-slide>
        @endposts
    </x-organizers.carousel>
@endif

@unless ($block->preview)
    </div>
@endunless
