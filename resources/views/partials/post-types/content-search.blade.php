<x-content.media image-direction="right" alignment="start" clickable>
    <x-slot name="image">
        @if(has_post_thumbnail())
            <x-content.image :id="get_post_thumbnail_id()" size="thumbnail" aspect-ratio="4/3" figure-class="w-full h-full" />
        @else
            <div class="w-full aspect-4/3 bg-gray-200"></div>
        @endif
    </x-slot>

    <div class="space-y-2">
        <x-ui.heading :level="5" size="2xl">
            <a href="{{ get_permalink() }}" class="after:absolute after:inset-0 after:z-30">
                {!! $title !!}
            </a>
        </x-ui.heading>

        <p class="text-gray-700 line-clamp-2">{!! get_the_excerpt() !!}</p>

        <x-ui.link :link="['href' => get_permalink()]" arrow="right" size="lg" theme-color="primary">
            {!! __('Read More', 'sleak') !!}
        </x-ui.link>
    </div>
</x-content.media>