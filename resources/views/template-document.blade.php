{{--
    Template Name: Document page template
--}}

@extends('templates.app')

@section('content')
    @if(! $pageSettings->hidePageHeader)
        <x-organizers.section size="2xl" content-width="wide" theme-color="primary" vertical-align="end" class="aspect-2/1 md:aspect-3/1 dark" :background-image="get_post_thumbnail_id()">
            <x-organizers.container text-align="center">
                @include('partials.page-header')

                <div x-data="{ open: false }">
                    <x-ui.button @click="openOffcanvas('offcanvas-table-of-contents')" class="inline-flex lg:hidden" type="button" :pill="true" theme-type="outline" aria-controls="offcanvas-table-of-contents">
                        {!! __('Menu', 'sleak') !!}
                    </x-ui.button>
                </div>
            </x-organizers.container>
        </x-organizers.section>
    @endif

    <x-organizers.section size="lg">
        <x-organizers.container>
            <x-organizers.grid gap="default" gap-sm="default" gap-md="large" gap-lg="large">
                <x-organizers.grid-column size="12" size-lg="8" vertical-spacing="default">
                    @noposts
                        <x-ui.alert>
                            {{ __('No content was found', 'sleak') }}
                        </x-ui.alert>
                    @endnoposts

                    @posts                
                        @includeFirst(single_views(get_post_type()))
                    @endposts
                </x-organizers.grid-column>

                <x-organizers.grid-column size="12" size-lg="4">
                    <x-features.table-of-contents />
                </x-organizers.grid-column>
            </x-organizers.grid>
        </x-organizers.container>
    </x-organizers.section>
@endsection
