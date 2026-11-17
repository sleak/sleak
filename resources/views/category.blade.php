@extends('templates.app')

@section('content')
    <x-organizers.section size="2xl" content-width="wide" :background-image="$category->imageId()" overlay="bottom" vertical-align="end" class="dark aspect-2/1 md:aspect-3/1">
        <x-organizers.container size="prose" text-align="center" vertical-spacing="compact" class="relative z-10">            
           @include('partials.page-header')
        </x-organizers.container>
    </x-organizers.section>

    <x-organizers.section size="lg" vertical-spacing="relaxed">
        <x-organizers.container>
            <x-navigation.breadcrumb :breadcrumbs="$breadcrumbs" />

            @noposts
                <x-ui.alert theme-color="warning">
                    {{ __('Sorry, no results were found.', 'sleak') }}
                </x-ui.alert>
            @endnoposts

            <x-organizers.grid element="ul" cols="1" cols-md="2" gap="default" gap-md="relaxed" gap-lg="large">
                @posts
                    @includeFirst(['partials.post-types.content-' . get_post_type(), 'partials.post-types.content'], ['element' => 'li'])
                @endposts
            </x-organizers.grid>
        </x-organizers.container>

        <x-organizers.container text-align="center">
            {!! $pagination !!}
        </x-organizers.container>
    </x-organizers.section>
@endsection
