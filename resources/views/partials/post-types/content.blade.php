<article @php(post_class())>
    <header>
        <x-ui.heading :level="2" class="entry-title">
            <a href="{{ get_permalink() }}">
                {!! $title !!}
            </a>
        </x-ui.heading>

        @include('partials.entry-meta')
    </header>

    <div class="entry-summary">
        @php(the_excerpt())
    </div>
</article>
