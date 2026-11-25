@extends('templates.app')

@section('content')
    <x-organizers.section>
        <x-organizers.container size="content">
            @include('partials.page-header')

            @noposts
                <x-ui.alert type="warning">
                    {!! __('Sorry, no results were found.', 'sleak') !!}
                </x-ui.alert>
            @endnoposts

            @posts
                @includeFirst(entry_views(get_post_type()))
            @endposts

            {!! get_the_posts_navigation() !!}
        </x-organizers.container>
    </x-organizers.section>
@endsection