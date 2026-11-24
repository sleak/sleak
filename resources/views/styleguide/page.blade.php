@extends('templates.app')

@section('content')
    <x-organizers.section size="2xl" theme-color="primary" class="mx-auto max-w-wide rounded-large">
        <x-organizers.container size="prose" text-align="center">
            <x-ui.heading :level="1">{{ __('Style guide', 'sleak') }}</x-ui.heading>

            <p class="text-center text-secondary">
                {{ __('Sleak is a modern, clean, and responsive theme for WordPress. It is built with Tailwind CSS and Alpine.js, and is designed to be easy to use and customize.', 'sleak') }}
            </p>
        </x-organizers.container>
    </x-organizers.section>

    <x-organizers.section size="lg">
        <x-organizers.container size="wide">
            <div class="lg:hidden" x-data>
                <x-ui.button type="button" variant="outline" pill @click="openDrawer('drawer-styleguide')">
                    {{ __('Menu', 'sleak') }}
                </x-ui.button>
            </div>

            <div class="lg:grid lg:grid-cols-[16rem_minmax(0,1fr)] lg:items-start lg:gap-large">
                <aside class="hidden lg:sticky lg:top-24 lg:block lg:max-h-[calc(100vh-8rem)] lg:overflow-y-auto">
                    @include('styleguide.sidebar', ['catalog' => $catalog])
                </aside>

                <div class="flex min-w-0 flex-col gap-large">
                    @foreach ($catalog as $group)
                        @foreach ($group['entries'] as $entry)
                            @include('styleguide.section', ['entry' => $entry])
                        @endforeach
                    @endforeach
                </div>
            </div>
        </x-organizers.container>
    </x-organizers.section>

    <x-ui.drawer position="end" size="md" :title="__('Components', 'sleak')" data-ref="drawer-styleguide">
        @include('styleguide.sidebar', ['catalog' => $catalog])
    </x-ui.drawer>
@endsection
