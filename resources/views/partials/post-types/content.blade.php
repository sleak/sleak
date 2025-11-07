<x-content.card clickable>
    @if(has_post_thumbnail())
        <x-slot name="image">
            {!! the_post_thumbnail('large', ['class' => 'w-full h-full object-cover']) !!}
        </x-slot>
    @endif

    <div class="space-y-2">
        <x-ui.heading :level="4" class="entry-title">
            <a href="{{ get_permalink() }}" class="after:absolute after:inset-0 after:z-30">
                @title
            </a>
        </x-ui.heading>

        @include('partials.entry-meta')

        <p class="text-gray-700 line-clamp-3">{!! get_the_excerpt() !!}</p>
    </div>
</x-content.card>