<div
    x-data="offcanvas"
    data-position="{{ $position }}"
    data-size="{{ $size }}"
    {!! $attributes->merge($attr) !!}
>
    <div class="leading-normal">
        {{ $trigger ?? '' }}
    </div>

    <div
        x-ref="backdrop"
        x-cloak
        x-show="open"
        x-transition:enter="transition ease-out duration-300 motion-reduce:transition-none"
        x-transition:enter-start="opacity-0"
        x-transition:enter-end="opacity-100"
        x-transition:leave="transition ease-in duration-300 motion-reduce:transition-none"
        x-transition:leave-start="opacity-100"
        x-transition:leave-end="opacity-0"
        x-on:click="open = false"
        class="z-90 fixed inset-0 bg-gray-700/75 dark:bg-gray-300/50 backdrop-blur-xs"
        aria-hidden="true"
    ></div>

    <div
        x-cloak
        x-show="open"
        x-bind="transitionClasses"
        x-transition:enter="transition-transform transition-opacity duration-750 ease-[linear(0,0.008_1.1%,0.034_2.3%,0.134_4.9%,0.264_7.3%,0.683_14.3%,0.797_16.5%,0.89_18.6%,0.967_20.7%,1.027_22.8%,1.073_25%,1.104_27.3%,1.123_30.6%,1.119_34.3%,1.018_49.5%,0.988_58.6%,0.985_65.2%,1_84.5%,1)] motion-reduce:transition-none"
        x-transition:leave="transition-transform transition-opacity duration-750 ease-[linear(0,0.008_1.1%,0.034_2.3%,0.134_4.9%,0.264_7.3%,0.683_14.3%,0.797_16.5%,0.89_18.6%,0.967_20.7%,1.027_22.8%,1.073_25%,1.104_27.3%,1.123_30.6%,1.119_34.3%,1.018_49.5%,0.988_58.6%,0.985_65.2%,1_84.5%,1)] motion-reduce:transition-none"
        x-trap.inert{{ $noscroll ? '.noscroll' : '' }}{{ !$autofocus ? '.noautofocus' : '' }}="open"
        x-on:click.outside="open = false"
        x-on:keydown.escape.prevent="open = false"
        tabindex="-1"
        role="dialog"
        aria-labelledby="{{ $titleId }}"
        class="fixed z-100 flex flex-col bg-white shadow-lg will-change-transform rounded-xl contrast-more:ring-1 contrast-more:ring-black"
        x-bind:class="containerClasses"
    >
        @if($title || isset($header))
            <div
                class="flex min-h-16 flex-none items-center justify-between border-b border-gray-100 contrast-more:border-black px-5 md:px-7"
            >
                @isset($header)
                    {!! $header !!}
                @elseif($title)
                    <x-ui.heading :level="3" size="xl" id="{!! $titleId !!}">{{ $title }}</x-ui.heading>
                @endif
                
                <x-ui.icon size="sm" type="boxed" element="button" x-on:click="open = false" aria-label="Close offcanvas" pill>
                    <x-heroicon-o-x-mark class="size-5" />
                </x-ui.icon>
            </div>
        @endif

        <div class="flex grow flex-col overflow-y-auto p-5 md:p-7 space-y-4">
            {!! $slot !!}
        </div>

        @isset($footer)
            <div class="flex items-center justify-end gap-3 border-t border-gray-100 contrast-more:border-black px-5 py-4 md:px-7">
                {!! $footer !!}
            </div>
        @endisset
    </div>
</div>

