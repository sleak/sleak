@extends('templates.app')

@section('content')
    <x-organizers.section size="2xl" class="min-h-[60vh] flex items-center">
        <x-organizers.container size="3xl" class="text-center">
            <div class="mb-8">
                <h1 class="text-9xl font-bold text-gray-200 dark:text-gray-800 mb-4 tracking-tight">
                    404
                </h1>
            </div>

            <x-ui.heading :level="1" size="5xl" class="text-gray-900 dark:text-gray-100 mb-4 font-bold">
                {!! __('Page not found', 'sleak') !!}
            </x-ui.heading>

            <p class="text-lg text-gray-600 dark:text-gray-400 mb-8 max-w-2xl mx-auto">
                {!! __('Sorry, but the page you are trying to view does not exist.', 'sleak') !!}
            </p>

            <div class="flex flex-col sm:flex-row items-center justify-center gap-4">
                <x-ui.button 
                    theme-color="primary" 
                    size="lg"
                    :link="['href' => home_url('/')]"
                    chevron
                >
                    {!! __('Go to homepage', 'sleak') !!}
                </x-ui.button>
                
                <x-ui.button 
                    theme-color="primary" 
                    theme-type="outline" 
                    size="lg"
                    onclick="window.history.back()"
                >
                    {!! __('Go back', 'sleak') !!}
                </x-ui.button>
            </div>
        </x-organizers.container>
    </x-organizers.section>
@endsection
