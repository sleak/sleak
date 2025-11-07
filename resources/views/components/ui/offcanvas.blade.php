<div
    x-data="offcanvas"
    data-position="{{ $position }}"
    data-size="{{ $size }}"
    data-mobile-full-width="{{ $mobileFullWidth ? 'true' : 'false' }}"
    {!! $attributes->merge($attr) !!}
>
    {{ $trigger ?? '' }}

    <div
        x-ref="backdrop"
        x-cloak
        x-show="open"
        x-trap.inert{{ $noscroll ? '.noscroll' : '' }}{{ !$autofocus ? '.noautofocus' : '' }}="open"
        x-transition:enter="transition ease-out duration-300 motion-reduce:transition-none"
        x-transition:enter-start="opacity-0"
        x-transition:enter-end="opacity-100"
        x-transition:leave="transition ease-in duration-300 motion-reduce:transition-none"
        x-transition:leave-start="opacity-100"
        x-transition:leave-end="opacity-0"
        x-on:keydown.esc.prevent="open = false"
        tabindex="-1"
        role="dialog"
        aria-labelledby="offcanvas-title"
        class="z-90 fixed inset-0 overflow-hidden bg-gray-700/75 dark:bg-gray-300/50 backdrop-blur-xs"
    >
        <div
            x-cloak
            x-show="open"
            x-on:click.away="open = false"
            x-bind="transitionClasses"
            x-transition:enter="transition duration-500 motion-reduce:transition-none"
            x-transition:leave="transition ease-in duration-300 motion-reduce:transition-none"
            x-effect="if (open) { $el.style.setProperty('transition-timing-function', easingFunction, 'important') }"
            role="document"
            class="absolute flex flex-col bg-white shadow-lg will-change-transform rounded-xl contrast-more:ring-1 contrast-more:ring-black"
            x-bind:class="containerClasses"
        >
            @if($title)
                <div
                    class="flex min-h-16 flex-none items-center justify-between border-b border-zinc-100 contrast-more:border-black px-5 md:px-7"
                >
                    <h3 id="offcanvas-title" class="py-5 font-semibold">{{ $title }}</h3>
                    
                    <x-ui.button
                        theme-type="outline"
                        size="xs"
                        x-on:click="open = false"
                        type="button"
                        aria-label="Close offcanvas"
                    >
                        <x-heroicon-o-x-mark class="size-5" />
                    </x-ui.button>
                </div>
            @endif

            <div class="flex grow flex-col overflow-y-auto p-5 md:p-7 space-y-4">
                {{ $slot }}
            </div>

            @isset($footer)
                <div class="flex items-center justify-end gap-3 border-t border-zinc-100 contrast-more:border-black px-5 py-4 md:px-7">
                    {{ $footer }}
                </div>
            @endisset
        </div>
    </div>
</div>

