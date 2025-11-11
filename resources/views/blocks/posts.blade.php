@unless ($block->preview)
    <div {{ $attributes }}>
@endunless

{{-- @query($query) --}}

{{-- @noposts($query)
    <p>{{ $block->preview ? 'Configure the posts block...' : 'No posts found!' }}</p>
@endnoposts --}}

@query($query_args)

@if ($appearance === 'grid')
    <x-organizers.grid cols="1" cols-sm="2" cols-lg="3" gap="4" gap-lg="6">
        @posts
            @includeFirst(['partials.post-types.content-' . get_post_type(), 'partials.post-types.content'])
        @endposts
    </x-organizers.grid>
@elseif ($appearance === 'carousel')
    <x-organizers.carousel 
        :options="['loop' => false, 'align' => 'start']"
        :md="['slidesToScroll' => 2]"
        :lg="['slidesToScroll' => 3]"
    >
        @posts
            <div class="flex-[0_0_100%] md:flex-[0_0_50%] lg:flex-[0_0_33.333%] min-w-0">
                @includeFirst(['partials.post-types.content-' . get_post_type(), 'partials.post-types.content'])
            </div>
        @endposts
    </x-organizers.carousel>
@endif

@unless ($block->preview)
    </div>
@endunless
