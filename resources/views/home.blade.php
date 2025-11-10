@extends('templates.app')

@section('content')
    <x-organizers.section size="2xl" content-width="wide" theme-color="primary" align="end" class="dark lg:rounded-2xl aspect-2/1 md:aspect-3/1">
        <x-organizers.container size="md" text-align="center" vertical-spacing="2">            
           @include('partials.page-header')
        </x-organizers.container>
    </x-organizers.section>

    <x-organizers.section size="lg" :vertical-spacing="5">
        <x-organizers.container>
            <x-navigation.breadcrumb :breadcrumbs="$breadcrumbs" />

            @noposts
                <x-ui.alert theme-color="warning">
                    {{ __('Sorry, no results were found.', 'sleak') }}
                </x-ui.alert>
            @endnoposts

            <x-organizers.grid cols="1" cols-md="2" gap="4" gap-md="6" gap-lg="8">
                @posts
                    @includeFirst(['partials.post-types.content-' . get_post_type(), 'partials.post-types.content'])
                @endposts
            </x-organizers.grid>
        </x-organizers.container>

        <x-organizers.container text-align="center">
            {!! $pagination !!}
        </x-organizers.container>
    </x-organizers.section>
@endsection
