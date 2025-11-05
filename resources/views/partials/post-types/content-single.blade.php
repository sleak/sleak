<x-section>
    <x-container size="6xl">
        <article @php(post_class('h-entry'))>
            <header>
                <x-ui.heading :level="1">{!! $title !!}</x-ui.heading>

                @include('partials.entry-meta')
            </header>

            <div class="e-content">
                @php(the_content())
            </div>
        </article>
    </x-container>
</x-section>