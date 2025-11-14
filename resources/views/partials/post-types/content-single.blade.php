@if(has_post_thumbnail())
    <x-organizers.section class="aspect-2/1 md:aspect-3/1 lg:rounded-2xl" content-width="wide" :background-image="get_the_post_thumbnail_url(get_the_ID(), 'full')"></x-organizers.section>
@endif

<x-organizers.section>
    <x-organizers.container size="4xl">
        <x-navigation.breadcrumb :breadcrumbs="$breadcrumbs" />

        <article @php(post_class('h-entry space-y-4'))>
            <header class="space-y-2">
                <x-ui.heading :level="1" size="5xl">
                    {!! $title !!}
                </x-ui.heading>

                @include('partials.entry-meta')
            </header>

            <div class="e-content space-y-5">
                @php(the_content())
            </div>
        </article>
    </x-organizers.container>
</x-organizers.section>