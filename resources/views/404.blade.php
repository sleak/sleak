@extends('templates.app')

@section('content')
    <x-organizers.section size="2xl" class="min-h-[60vh] flex items-center">
        <x-organizers.container size="prose" vertical-spacing="relaxed" class="text-center">
            <div class="mb-6">
                @svg('general.404', 'w-full max-w-[500px] h-auto text-brand-primary mx-auto')
            </div>

            <div class="space-y-subtle">
                <x-ui.heading :level="5" class="text-brand-primary font-bold">
                    {!! __('Page not found', 'sleak') !!}
                </x-ui.heading>

                <x-ui.heading :level="2">
                    {!! __('Whoops! That page doesn’t exist.', 'sleak') !!}
                </x-ui.heading>
            </div>

            <div class="flex items-center justify-center gap-default">
                <x-ui.button theme-color="primary" :link="['href' => home_url('/')]" chevron>
                    {!! __('Go to homepage', 'sleak') !!}
                </x-ui.button>
                
                <x-ui.button theme-color="primary" theme-type="outline" onclick="window.history.back()" chevron>
                    {!! __('Go back', 'sleak') !!}
                </x-ui.button>
            </div>
        </x-organizers.container>
    </x-organizers.section>
@endsection
