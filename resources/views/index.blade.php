@extends('templates.app')

@section('content')
    <x-organizers.section>
        <x-organizers.container size="content">
            @include('partials.page-header')

            @noposts
                <x-ui.alert type="warning">
                    {!! __('Sorry, no results were found.', 'sleak') !!}
                </x-alert>
            @endnoposts

            @posts
                @includeFirst(['partials.post-types.content-' . get_post_type(), 'partials.post-types.content'])
            @endposts

            {!! get_the_posts_navigation() !!}
        </x-organizers.container>
    </x-organizers.section>
@endsection