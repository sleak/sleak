@extends('templates.app')

@section('content')
    <x-section>
        <x-container>
            @posts
                @include('partials.page-header')
                @includeFirst(['partials.post-types.content-page', 'partials.post-types.content'])
            @endposts
        </x-container>
    </x-section>
@endsection
