@extends('templates.app')

@section('content')
    <livewire:advanced-search :query="$query ?? ''" />
@endsection
