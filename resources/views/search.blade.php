@extends('templates.app')

@section('content')
    <x-organizers.section>
        <x-organizers.container size="6xl">
            @include('partials.page-header')

            @noposts
                <x-ui.alert type="warning">
                    {!! __('Sorry, no results were found.', 'sleak') !!}
                </x-alert>
            @endnoposts
            
            @posts
                @includeFirst(['partials.post-types.content-search', 'partials.post-types.content'])

                @if (!$loop->last)
                    <hr class="my-4 border-gray-200">
                @endif
            @endposts
        </x-organizers.container>

        <x-organizers.container text-align="center">
            {!! $pagination !!}
        </x-organizers.container>
    </x-organizers.section>
@endsection
