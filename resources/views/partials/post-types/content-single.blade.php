<x-organizers.section>
    <x-organizers.container size="6xl">
        <x-navigation.breadcrumb :breadcrumbs="$breadcrumbs" />

        <article @php(post_class('h-entry'))>
            <header>
                <x-ui.heading :level="1">{!! $title !!}</x-ui.heading>

                @include('partials.entry-meta')
            </header>

            <div class="e-content">
                @php(the_content())
            </div>
        </article>
    </x-organizers.container>
</x-organizers.section>