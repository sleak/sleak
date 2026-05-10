<div {!! $headerWrapperAttributes !!}>
    @if (!$isTransparent)
        <div x-cloak x-show="scrolled" class="h-18"></div>
    @endif

   <header class="{{ $headerElementClasses }}" :class="headerElementDynamicClasses">
        @if ($hasHeaderTop)
            <div id="header-top" x-show="showHeaderTop" x-collapse>
                <div id="header-top-admin-bar-target" aria-hidden="true"></div>

                @if ($headerTopContent)
                    <div class="header-top-content">
                        {!! $headerTopContent !!}
                    </div>
                @endif
            </div>
        @endif

        <div class="{{ $headerInnerClasses }}" :class="headerInnerDynamicClasses">
            <x-organizers.container size="8xl">
                <div class="flex items-center justify-between">
                    <div class="flex lg:flex-1 gap-x-4">
                        <a href="{{ home_url('/') }}" aria-label="{!! $siteName !!}">
                            @svg('logotypes.sleak', 'h-7 w-auto')
                        </a>

                        <a class="sr-only focus:not-sr-only" href="#main">
                            {{ __('Skip to content', 'sleak') }}
                        </a>
                    </div>

                    <div class="flex items-center gap-6">
                        <div class="hidden lg:block">
                            <x-modules.primary-navigation />
                        </div>

                        <div class="h-4 w-px bg-gray-400 dark:bg-gray-600 alternate:bg-gray-800 hidden lg:block"></div>

                        <div class="items-center gap-2 hidden sm:flex">
                            <x-ui.icon element="button" :aria-label="__('Search', 'sleak')" x-bind:aria-expanded="searchOpen ? 'true' : 'false'" aria-haspopup="dialog" aria-controls="offcanvas-search" @click="openOffcanvas('offcanvas-search')" cursor="pointer">
                                <x-heroicon-o-magnifying-glass />
                            </x-ui.icon>

                            <x-ui.icon element="button" x-bind:aria-expanded="favoritesOpen ? 'true' : 'false'" aria-haspopup="dialog" aria-controls="offcanvas-favorites" @click="openOffcanvas('offcanvas-favorites')" cursor="pointer">
                                <x-heroicon-o-heart />

                                <x-slot name="badge">
                                    <x-ui.badge size="sm" theme-color="primary" pill equilateral>3</x-ui.badge>
                                </x-slot>
                            </x-ui.icon>
                        </div>

                        <div class="hidden lg:block">
                            <x-ui.button theme-color="primary" :link="['href' => route('styleguide')]">
                                <x-ui.icon size="xs" class="mr-2">
                                    <x-heroicon-o-paint-brush class="size-4" />
                                </x-ui.icon>

                                <span>{!! __('Style guide', 'sleak') !!}</span>
                            </x-ui.button>
                        </div>

                        <div class="h-4 w-px bg-gray-400 dark:bg-gray-600 alternate:bg-gray-800 hidden sm:block"></div>

                        <x-ui.theme-switcher />

                        <div class="flex lg:hidden">
                            <x-ui.button theme-type="outline" size="xs" element="button" :aria-label="__('Open main menu', 'sleak')" x-bind:aria-expanded="mainMenuOpen ? 'true' : 'false'" aria-haspopup="dialog" aria-controls="offcanvas-menu" @click="openOffcanvas('offcanvas-menu')">
                                <x-heroicon-o-bars-3 class="size-6" />
                            </x-ui.button>
                        </div>
                    </div>
                </div>
            </x-organizers.container>
        </div>
    </header>

    <x-ui.offcanvas position="end" size="sm" :title="__('Menu', 'sleak')" class="lg:hidden" data-ref="offcanvas-menu">
        <x-modules.mobile-navigation class="-mx-2 !w-auto" />

        <x-slot name="footer">
            <x-ui.button theme-type="outline" class="w-full" :link="['href' => route('styleguide')]">
                <x-ui.icon size="xs" class="mr-2">
                    <x-heroicon-o-paint-brush class="size-4" />
                </x-ui.icon>

                <span>{!! __('Style guide', 'sleak') !!}</span>
            </x-ui.button>
        </x-slot>
    </x-ui.offcanvas>

    <x-ui.offcanvas position="end" size="md" :title="__('Search', 'sleak')" data-ref="offcanvas-search">
        <livewire:search />
    </x-ui.offcanvas>

    <x-ui.offcanvas position="end" data-ref="offcanvas-favorites">
        <x-slot name="header">
            @set($titleId, $component->titleId())
            
            <x-ui.heading :level="3" size="xl" :id="$titleId" class="flex items-center gap-2">
                <x-ui.icon class="mr-2">
                    <x-heroicon-o-heart />

                    <x-slot name="badge">
                        <x-ui.badge size="sm" theme-color="primary" pill equilateral>3</x-ui.badge>
                    </x-slot>
                </x-ui.icon>

                {!! __('Favorites', 'sleak') !!}
            </x-ui.heading>
        </x-slot>

        <x-ui.alert type="info">
            <p>{!! __('No favorites yet', 'sleak') !!}</p>
        </x-ui.alert>
    </x-ui.offcanvas>
</div>