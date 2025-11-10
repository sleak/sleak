<div x-data="header" x-cloak class="relative">
    <div x-show="scrolled" class="h-18 transition-all motion-reduce:transition-none duration-300" style="display: none;"></div>

    <header class="relative transition-all motion-reduce:transition-none duration-300" :class="{'fixed top-0 left-0 right-0 z-50 pt-2': scrolled, 'relative': !scrolled}" aria-label="Global">
        <x-organizers.container size="7xl">
            <div 
                class="bg-transparent transition-all motion-reduce:transition-none duration-300 py-3"
                :class="{
                    'px-6 bg-white/80 contrast-more:bg-white dark:bg-gray-100/80 backdrop-blur-xl backdrop-saturate-200 contrast-more:backdrop-transparent rounded-xl shadow-xl shadow-gray-200/20 border border-gray-300/30 contrast-more:ring-1 contrast-more:ring-black': scrolled,
                    'bg-transparent rounded-xl border-gray-300/30': !scrolled
                }"
            >
                <div class="flex items-center justify-between">
                    <div class="flex lg:flex-1">
                        <a href="{{ home_url('/') }}">
                            <span class="sr-only">{!! $siteName !!}</span>
                            @svg('logotypes.sleak', 'h-7 w-auto')
                        </a>

                        <a class="sr-only focus:not-sr-only" href="#main">
                            {{ __('Skip to content', 'sleak') }}
                        </a>
                    </div>

                    <div class="flex items-center gap-6">
                        <div class="hidden lg:block">
                            <x-navigation.menu :items="$primaryNavigation" />
                        </div>

                        <div class="h-4 w-px bg-gray-200"></div>

                        <div class="flex items-center gap-3">
                            <x-ui.icon @click="openOffcanvas('offcanvas-search')" cursor="pointer">
                                @svg('icons.search')
                            </x-ui.icon>

                            <x-ui.icon @click="openOffcanvas('offcanvas-favorites')" cursor="pointer">
                                @svg('icons.heart')

                                <x-slot name="badge">
                                    <x-ui.badge size="sm" theme-color="primary" pill equilateral>12</x-ui.badge>
                                </x-slot>
                            </x-ui.icon>
                        </div>

                        <div class="hidden lg:block">
                            @set($compactMenu, [
                                [
                                    'items' => [
                                        ['label' => __('Profile', 'sleak'), 'icon' => 'heroicon-o-user-circle', 'link' => ['href' => '#']],
                                        ['label' => __('Settings', 'sleak'), 'icon' => 'heroicon-o-cog-6-tooth', 'link' => ['href' => '#']],
                                        ['label' => __('Sign out', 'sleak'), 'icon' => 'heroicon-o-arrow-right-on-rectangle', 'link' => ['href' => '#']],
                                    ],
                                ],
                            ])

                            <x-ui.dropdown :menu-items="$compactMenu" align="end" trigger-label="{{ __('Profile Menu', 'sleak') }}" />
                        </div>

                        <div class="h-4 w-px bg-gray-200"></div>

                        <x-ui.theme-switcher />

                        <div class="flex lg:hidden">
                            <x-ui.button theme-type="outline" size="xs" :aria-label="__('Open main menu', 'sleak')" @click="openOffcanvas('mobile-menu')">
                                <x-heroicon-o-bars-3 class="size-6" />
                            </x-ui.button>
                        </div>
                    </div>
                </div>
            </div>
        </x-organizers.container>
    </header>

    <x-ui.offcanvas position="end" size="sm" :title="__('Menu', 'sleak')" class="lg:hidden" data-ref="mobile-menu">
        {{-- <x-navigation.menu :items="$primaryNavigation" class="flex! flex-col gap-y-2" /> --}}
    </x-ui.offcanvas>

    <x-ui.offcanvas position="end" size="md" title="Search" data-ref="offcanvas-search">
        {{-- <form action="#">
            <x-forms.input 
                id="input-search" 
                input-name="search" 
                type="search" 
                placeholder="Search" 
                leading-icon="magnifying-glass"
            />
        </form> --}}
        <form role="search" method="get" id="searchform" action="{!! home_url('/') !!}" >
            <x-forms.label class="sr-only" for="s">{!! __('Search', 'sleak') !!}: </x-forms.label>
            <x-forms.input 
                id="s" 
                input-name="s" 
                type="search" 
                :value="get_search_query()"
                placeholder="Search" 
                leading-icon="magnifying-glass"
            />
        </form>
    </x-ui.offcanvas>

    <x-ui.offcanvas position="end" title="Favorites" data-ref="offcanvas-favorites">
        <div class="flex flex-col gap-y-4">
            <x-content.media size="xs">
                <x-slot name="image">
                    <img src="https://picsum.photos/200/200?random=12" alt="Media image" class="w-full h-auto rounded-xl" />
                </x-slot>
                <div class="space-y-1">
                    <x-ui.heading :level="5" size="sm">Extra Small Media Card</x-ui.heading>
                    <p class="text-gray-700 text-xs">Extra small size with minimal padding.</p>
                </div>
            </x-content.media>

            <x-content.media size="xs">
                <x-slot name="image">
                    <img src="https://picsum.photos/200/200?random=12" alt="Media image" class="w-full h-auto rounded-xl" />
                </x-slot>
                <div class="space-y-1">
                    <x-ui.heading :level="5" size="sm">Extra Small Media Card</x-ui.heading>
                    <p class="text-gray-700 text-xs">Extra small size with minimal padding.</p>
                </div>
            </x-content.media>

            <x-content.media size="xs">
                <x-slot name="image">
                    <img src="https://picsum.photos/200/200?random=12" alt="Media image" class="w-full h-auto rounded-xl" />
                </x-slot>
                <div class="space-y-1">
                    <x-ui.heading :level="5" size="sm">Extra Small Media Card</x-ui.heading>
                    <p class="text-gray-700 text-xs">Extra small size with minimal padding.</p>
                </div>
            </x-content.media>
        </div>
    </x-ui.offcanvas>
</div>