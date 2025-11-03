@extends('templates.app')

@section('content')
    @posts
        @includeFirst(['partials.post-types.content-single-' . get_post_type(), 'partials.post-types.content-single'])
    @endposts
@endsection
