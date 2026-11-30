<div
    x-data="drawer"
    data-position="{{ $position }}"
    data-size="{{ $size }}"
    data-autofocus="{{ $autofocus ? 'true' : 'false' }}"
    {!! $attributes->except('aria-label')->merge($attr) !!}
>
    <div class="leading-normal">
        {{ $trigger ?? '' }}
    </div>

    <div
        x-cloak
        x-show="open"
        x-transition:enter="transition ease-out duration-300 motion-reduce:transition-none"
        x-transition:enter-start="opacity-0"
        x-transition:enter-end="opacity-100"
        x-transition:leave="transition ease-in duration-300 motion-reduce:transition-none"
        x-transition:leave-start="opacity-100"
        x-transition:leave-end="opacity-0"
        x-on:click="open = false"
        class="z-80 fixed inset-0 bg-drawer-overlay"
        aria-hidden="true"
    ></div>

    <div
        x-ref="panel"
        x-cloak
        x-show="open"
        x-bind="transitionClasses"
        x-transition:enter="transition-transform transition-opacity duration-750 ease-[linear(0,0.008_1.1%,0.034_2.3%,0.134_4.9%,0.264_7.3%,0.683_14.3%,0.797_16.5%,0.89_18.6%,0.967_20.7%,1.027_22.8%,1.073_25%,1.104_27.3%,1.123_30.6%,1.119_34.3%,1.018_49.5%,0.988_58.6%,0.985_65.2%,1_84.5%,1)] motion-reduce:transition-none"
        x-transition:leave="transition-transform transition-opacity duration-750 ease-[linear(0,0.008_1.1%,0.034_2.3%,0.134_4.9%,0.264_7.3%,0.683_14.3%,0.797_16.5%,0.89_18.6%,0.967_20.7%,1.027_22.8%,1.073_25%,1.104_27.3%,1.123_30.6%,1.119_34.3%,1.018_49.5%,0.988_58.6%,0.985_65.2%,1_84.5%,1)] motion-reduce:transition-none"
        x-trap.inert{{ $noscroll ? '.noscroll' : '' }}{{ !$autofocus ? '.noautofocus' : '' }}="open"
        x-on:click.outside="open = false"
        x-on:keydown.escape.prevent="open = false"
        @if($dataRef) id="{{ $dataRef }}" @endif
        tabindex="-1"
        role="dialog"
        aria-modal="true"
        @if($title || isset($header))
            aria-labelledby="{{ $titleId }}"
        @elseif($attributes->get('aria-label'))
            aria-label="{{ $attributes->get('aria-label') }}"
        @endif
        class="fixed z-90 flex flex-col overflow-hidden rounded-large bg-drawer-bg text-drawer-body shadow-lg will-change-transform contrast-more:ring-1 contrast-more:ring-contrast {{ ($title || isset($header)) ? '' : 'min-h-16' }}"
        x-bind:class="containerClasses"
    >
        @unless($title || isset($header))
            <div class="absolute end-3 top-3 z-10 md:end-4 md:top-4">
                <x-ui.icon size="sm" variant="soft" element="button" x-on:click="open = false" aria-label="{{ __('Close drawer', 'sleak') }}" pill>
                    <x-heroicon-o-x-mark />
                </x-ui.icon>
            </div>
        @endunless

        @if($title || isset($header))
            <div
                class="flex min-h-16 flex-none items-center justify-between border-b border-drawer-border contrast-more:border-contrast px-5 md:px-7"
            >
                @isset($header)
                    {!! $header !!}
                @elseif($title)
                    <x-ui.heading :level="3" size="heading-sm" id="{!! $titleId !!}" class="text-drawer-title">{{ $title }}</x-ui.heading>
                @endif

                <x-ui.icon size="sm" variant="soft" element="button" x-on:click="open = false" aria-label="{{ __('Close drawer', 'sleak') }}" pill>
                    <x-heroicon-o-x-mark />
                </x-ui.icon>
            </div>
        @endif

        <div x-ref="body" class="flex min-h-0 grow flex-col overflow-y-auto p-5 space-y-default md:p-7">
            {!! $slot !!}
        </div>

        @isset($footer)
            <div class="flex items-center justify-end gap-default border-t border-drawer-border contrast-more:border-contrast px-5 py-4 md:px-7">
                {!! $footer !!}
            </div>
        @endisset
    </div>
</div>
