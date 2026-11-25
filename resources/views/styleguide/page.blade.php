@extends('templates.app')

@section('content')
    <x-organizers.section size="2xl" content-width="wide" theme-color="primary">
        <x-organizers.container size="prose" text-align="center">
            <x-ui.heading :level="1">{{ __('Style guide', 'sleak') }}</x-ui.heading>

            <p class="text-center text-secondary">
                {{ __('Sleak is a modern, clean, and responsive theme for WordPress. It is built with Tailwind CSS and Alpine.js, and is designed to be easy to use and customize.', 'sleak') }}
            </p>

            <x-ui.button class="lg:hidden" type="button" variant="outline" pill @click="openDrawer('drawer-styleguide')">
                {{ __('Menu', 'sleak') }}
            </x-ui.button>
        </x-organizers.container>
    </x-organizers.section>

    <x-organizers.section size="lg">
        <x-organizers.container size="wide">
            <div class="lg:grid lg:grid-cols-[20rem_minmax(0,1fr)] lg:items-start lg:gap-large">
                <aside class="hidden rounded-large border border-border-subtle bg-page p-6 lg:sticky lg:top-24 lg:block lg:max-h-[calc(100vh-8rem)] lg:overflow-y-auto">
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
