@extends('templates.app')

@section('content')
    <x-section>
        <x-container size="6xl">
            @include('partials.page-header')

            @noposts
                <x-ui.alert type="warning">
                    {!! __('Sorry, no results were found.', 'sleak') !!}
                </x-alert>
            @endnoposts
            
            @posts
                @includeFirst(['partials.post-types.content-search', 'partials.post-types.content'])
            @endposts

            {!! get_the_posts_navigation() !!}
        </x-container>
    </x-section>
@endsection
