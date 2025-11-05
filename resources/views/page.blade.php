@extends('templates.app')

@section('content')
    <x-organizers.section>
        <x-organizers.container size="6xl">
            @posts
                @include('partials.page-header')
                @includeFirst(['partials.post-types.content-page', 'partials.post-types.content'])
            @endposts
        </x-organizers.container>
    </x-organizers.section>
@endsection
