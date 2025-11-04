<x-section>
    <x-container size="6xl">
        <article @php(post_class('h-entry'))>
            <header>
                <h1 class="p-name text-3xl font-semibold tracking-tight text-balance text-gray-900 sm:text-4xl">
                    {!! $title !!}
                </h1>

                @include('partials.entry-meta')
            </header>

            <div class="e-content">
                @php(the_content())
            </div>
        </article>
    </x-container>
</x-section>