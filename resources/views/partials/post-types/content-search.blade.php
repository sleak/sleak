<x-content.media image-direction="right" clickable>
    @if(has_post_thumbnail())
        <x-slot name="image">
            {!! the_post_thumbnail('large', ['class' => 'w-full h-full object-cover']) !!}
        </x-slot>
    @endif

    <div class="space-y-1">
        <x-ui.heading :level="5" size="2xl">
            <a href="{{ get_permalink() }}" class="after:absolute after:inset-0 after:z-30">
                {!! $title !!}
            </a>
        </x-ui.heading>

        <p class="text-gray-700 line-clamp-2">{!! get_the_excerpt() !!}</p>
    </div>
</x-content.media>