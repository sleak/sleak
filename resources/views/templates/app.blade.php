<!doctype html>
<html @php(language_attributes())>
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        @include('partials.theme-init')
        
        @php(do_action('get_header'))
        @php(wp_head())

        @vite(['resources/css/app.css'])
        @livewireStyles
    </head>

    <body {!! apply_filters('body_attributes', [])->get() !!}>
        @php(wp_body_open())

        <div id="app">
            @include('layouts.header')
            @include('layouts.main')
            @include('layouts.footer')
        </div>

        @php(do_action('get_footer'))
        @php(wp_footer())
        
        @livewireScripts
    </body>
</html>
