@extends('templates.app')

@section('content')
    <x-organizers.section>
        <x-organizers.container size="6xl">
            @posts
                <x-navigation.breadcrumb :breadcrumbs="$breadcrumbs" />
                
                @include('partials.page-header')
                @includeFirst(['partials.post-types.content-page', 'partials.post-types.content'])
            @endposts
        </x-organizers.container>
    </x-organizers.section>
@endsection
