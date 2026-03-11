{{--
    Template Name: Document page template
--}}

@extends('templates.app')

@section('content')
    @if(! $pageSettings->hidePageHeader)
        <x-organizers.section size="2xl" content-width="wide" theme-color="primary" align="end" class="aspect-2/1 md:aspect-3/1 lg:rounded-2xl dark" :background-image="get_the_post_thumbnail_url(get_the_ID(), 'full')">
            <x-organizers.container text-align="center">
                @include('partials.page-header')

                <div x-data="{ open: false }">
                    <x-ui.button @click="openOffcanvas('offcanvas-document-template')" class="inline-flex lg:hidden" type="button" :pill="true" theme-type="outline" aria-controls="offcanvas-sidebar-navigation">
                        {!! __('Menu', 'sleak') !!}
                    </x-ui.button>
                </div>
            </x-organizers.container>
        </x-organizers.section>
    @endif

    <x-organizers.section size="lg">
        <x-organizers.container>
            <x-organizers.grid :gap="3" :gap-sm="4" :gap-md="8" :gap-lg="12">
                <x-organizers.grid-column size="12" size-lg="8" vertical-spacing="3">
                    @noposts
                        <x-ui.alert>
                            {{ __('No content was found', 'sleak') }}
                        </x-ui.alert>
                    @endnoposts

                    @posts                
                        @includeFirst(['partials.post-types.content-single-page', 'partials.post-types.content-single'])
                    @endposts
                </x-organizers.grid-column>

                <x-organizers.grid-column size="12" size-lg="4">
                    @action('document_template_sidebar')
                </x-organizers.grid-column>
            </x-organizers.grid>
        </x-organizers.container>
    </x-organizers.section>
@endsection
