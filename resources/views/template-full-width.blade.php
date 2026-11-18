{{--
    Template Name: Fullwidth page template
--}}

@extends('templates.app')

@section('content')
    @includeFirst(single_views(get_post_type()))
@endsection
