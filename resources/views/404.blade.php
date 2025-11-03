@extends('templates.app')

@section('content')
    @include('partials.page-header')

    @noposts
        <x-ui.alert type="warning">
            {!! __('Sorry, but the page you are trying to view does not exist.', 'sleak') !!}
        </x-alert>
    @endnoposts
@endsection
