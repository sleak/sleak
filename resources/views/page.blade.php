@extends('templates.app')

@section('content')
    @if(!$pageSettings->hidePageHeader)
        <x-organizers.section size="2xl" content-width="wide" theme-color="primary" align="end" class="aspect-2/1 md:aspect-3/1 lg:rounded-2xl dark" :background-image="get_the_post_thumbnail_url(get_the_ID(), 'full')">
            <x-organizers.container :size="$pageSettings->contentWidth" text-align="center">
                @include('partials.page-header')
            </x-organizers.container>
        </x-organizers.section>
    @endif
    
    <x-organizers.section>
        <x-organizers.container :size="$pageSettings->contentWidth">
            <x-navigation.breadcrumb :breadcrumbs="$breadcrumbs" />

            @posts                
                @includeFirst(['partials.post-types.content-single-page', 'partials.post-types.content-single'])
            @endposts
        </x-organizers.container>
    </x-organizers.section>
@endsection
