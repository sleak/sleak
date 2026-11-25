<div {!! $headerWrapperAttributes !!}>
    @if (!$isTransparent)
        <div x-cloak x-show="scrolled" class="h-18"></div>
    @endif

   <header class="{{ $headerElementClasses }}" :class="headerElementDynamicClasses">
        @if ($hasHeaderTop)
            <div id="header-top" x-show="showHeaderTop" x-collapse>
                <div id="header-top-admin-bar-target"></div>

                @if ($headerTopContent)
                    <div class="header-top-content">
                        {!! $headerTopContent !!}
                    </div>
                @endif
            </div>
        @endif

        <div class="{{ $headerInnerClasses }}" :class="headerInnerDynamicClasses">
            <x-organizers.container size="wide">
                <div class="flex items-center justify-between">
                    <div class="flex lg:flex-1 gap-x-default">
                        <a href="{{ home_url('/') }}" aria-label="{!! $siteName !!}">
                            @svg('logotypes.sleak', 'h-7 w-auto')
                        </a>

                        <a class="sr-only focus:not-sr-only" href="#main">
                            {{ __('Skip to content', 'sleak') }}
                        </a>
                    </div>

                    <div class="flex items-center gap-default">
                        <div class="hidden lg:block">
                            <x-modules.primary-navigation />
                        </div>

                        <div class="h-4 w-px bg-border-default hidden lg:block"></div>

                        <div class="items-center gap-compact hidden sm:flex">
                            <x-ui.icon element="button" :aria-label="__('Search', 'sleak')" x-bind:aria-expanded="searchOpen ? 'true' : 'false'" aria-haspopup="dialog" aria-controls="drawer-search" @click="openDrawer('drawer-search')" cursor="pointer">
                                <x-heroicon-o-magnifying-glass />
                            </x-ui.icon>

                            @if (wp_get_environment_type() !== 'production')
                                <x-ui.icon element="button" x-bind:aria-expanded="favoritesOpen ? 'true' : 'false'" aria-haspopup="dialog" aria-controls="drawer-favorites" @click="openDrawer('drawer-favorites')" cursor="pointer">
                                    <x-heroicon-o-heart />

                                    <x-slot name="badge">
                                        <x-ui.chip size="sm" color="primary" variant="soft" pill equilateral>3</x-ui.chip>
                                    </x-slot>
                                </x-ui.icon>
                            @endif
                        </div>

                        @if (wp_get_environment_type() !== 'production' && app('router')->has('styleguide'))
                            <div class="hidden lg:block">
                                <x-ui.button color="primary" :link="['href' => route('styleguide')]">
                                    <x-ui.icon size="xs" class="mr-2">
                                        <x-heroicon-o-paint-brush />
                                    </x-ui.icon>

                                    <span>{{ __('Style guide', 'sleak') }}</span>
                                </x-ui.button>
                            </div>
                        @endif

                        <div class="h-4 w-px bg-border-default hidden sm:block"></div>

                        <x-ui.theme-switcher />

                        <div class="flex lg:hidden">
                            <x-ui.button variant="outline" size="xs" element="button" :aria-label="__('Open main menu', 'sleak')" x-bind:aria-expanded="mainMenuOpen ? 'true' : 'false'" aria-haspopup="dialog" aria-controls="drawer-menu" @click="openDrawer('drawer-menu')">
                                <x-heroicon-o-bars-3 class="size-6" />
                            </x-ui.button>
                        </div>
                    </div>
                </div>
            </x-organizers.container>
        </div>
    </header>

    <x-ui.drawer position="end" size="sm" :title="__('Menu', 'sleak')" class="lg:hidden" data-ref="drawer-menu">
        <x-modules.mobile-navigation class="-mx-2 !w-auto" />

        @if (wp_get_environment_type() !== 'production' && app('router')->has('styleguide'))
            <x-slot name="footer">
                <x-ui.button variant="outline" class="w-full" :link="['href' => route('styleguide')]">
                    <x-ui.icon size="xs" class="mr-2">
                        <x-heroicon-o-paint-brush class="size-4" />
                    </x-ui.icon>

                    <span>{{ __('Style guide', 'sleak') }}</span>
                </x-ui.button>
            </x-slot>
        @endif
    </x-ui.drawer>

    <x-ui.drawer position="end" size="md" :title="__('Search', 'sleak')" data-ref="drawer-search">
        <livewire:search lazy />
    </x-ui.drawer>

    @if (wp_get_environment_type() !== 'production')
    <x-ui.drawer position="end" data-ref="drawer-favorites">
        <x-slot name="header">
            @set($titleId, $component->titleId())
            
            <x-ui.heading :level="3" size="heading-sm" :id="$titleId" class="flex items-center gap-compact">
                <x-ui.icon class="mr-2">
                    <x-heroicon-o-heart />

                    <x-slot name="badge">
                        <x-ui.chip size="sm" color="primary" pill equilateral>3</x-ui.chip>
                    </x-slot>
                </x-ui.icon>

                {{ __('Favorites', 'sleak') }}
            </x-ui.heading>
        </x-slot>

        <x-ui.alert type="info">
            <p>{{ __('No favorites yet', 'sleak') }}</p>
        </x-ui.alert>
    </x-ui.drawer>
    @endif
</div>