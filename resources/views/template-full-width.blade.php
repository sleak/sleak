{{--
    Template Name: Fullwidth page template
--}}

@extends('templates.app')

@section('content')
    @posts                
        @includeFirst(single_views(get_post_type()))
    @endposts
@endsection
