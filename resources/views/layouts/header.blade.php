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
                            @svg('resources.images.svg.logotypes.sleak', 'h-7 w-auto')
                        </a>

                        <a class="sr-only focus:not-sr-only" href="#main">
                            {{ __('Skip to content', 'sleak') }}
                        </a>
                    </div>

                    <div class="flex items-center gap-4">
                        <div class="hidden lg:block">
                            <x-navigation.menu name="primary_navigation" />
                        </div>

                        <x-ui.theme-switcher />

                        <div class="flex lg:hidden">
                            <button 
                                type="button" 
                                class="-m-2.5 inline-flex items-center justify-center rounded-md p-2.5 text-gray-700" 
                                @click="openOffcanvas('mobile-menu')"
                                aria-label="Open main menu"
                            >
                                <span class="sr-only">Open main menu</span>
                                <x-heroicon-o-bars-3 class="size-6" />
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </x-organizers.container>
    </header>

    <x-ui.offcanvas position="end" size="sm" :title="__('Menu', 'sleak')" class="lg:hidden" data-ref="mobile-menu">
        <x-navigation.menu name="primary_navigation" class="flex! flex-col gap-y-2" />
    </x-ui.offcanvas>
</div>