<div
    x-data="dialog"
    data-size="{{ $size }}"
    data-confirmation="{{ $confirmation ? 'true' : 'false' }}"
    data-autofocus="{{ $autofocus ? 'true' : 'false' }}"
    {!! $attributes->except('aria-label')->merge($attr) !!}
>
    {{ $trigger ?? '' }}

    <div
        x-ref="backdrop"
        x-cloak
        x-show="open"
        x-trap.inert{{ $noscroll ? '.noscroll' : '' }}{{ !$autofocus ? '.noautofocus' : '' }}="open"
        x-transition:enter="transition motion-reduce:transition-none ease-out duration-300"
        x-transition:enter-start="opacity-0"
        x-transition:enter-end="opacity-100"
        x-transition:leave="transition motion-reduce:transition-none ease-in duration-200"
        x-transition:leave-start="opacity-100"
        x-transition:leave-end="opacity-0"
        x-on:keydown.esc.prevent="!confirmation && (open = false)"
        @if($dataRef) id="{{ $dataRef }}" @endif
        tabindex="-1"
        role="dialog"
        aria-modal="true"
        @if($title || isset($header))
            aria-labelledby="{{ $titleId }}"
        @elseif($attributes->get('aria-label'))
            aria-label="{{ $attributes->get('aria-label') }}"
        @endif
        class="z-100 fixed inset-0 flex items-center justify-center overflow-y-auto overflow-x-hidden bg-dialog-overlay p-4 will-change-auto lg:p-8"
    >
        <div
            x-cloak
            x-show="open"
            x-on:click.outside="!confirmation && (open = false)"
            x-transition:enter="transition motion-reduce:transition-none ease-out duration-300"
            x-transition:enter-start="opacity-0 scale-90 -translate-y-full"
            x-transition:enter-end="opacity-100 scale-100 translate-y-0"
            x-transition:leave="transition motion-reduce:transition-none ease-in duration-150"
            x-transition:leave-start="opacity-100 scale-100 translate-y-0"
            x-transition:leave-end="opacity-0 scale-125 translate-y-full"
            class="relative mx-auto flex w-full max-h-[calc(100dvh-2rem)] flex-col overflow-hidden rounded-large bg-dialog-bg text-dialog-body shadow-lg will-change-auto contrast-more:ring-1 contrast-more:ring-contrast lg:max-h-[calc(100dvh-4rem)] {{ ($title || isset($header)) ? '' : 'min-h-16' }}"
            x-bind:class="containerClasses"
        >
            @unless($title || isset($header))
                <div class="absolute end-3 top-3 z-10 md:end-4 md:top-4">
                    <x-ui.icon size="sm" variant="soft" element="button" x-on:click="open = false" aria-label="{{ __('Close dialog', 'sleak') }}" pill>
                        <x-heroicon-o-x-mark />
                    </x-ui.icon>
                </div>
            @endunless

            @if($title || isset($header))
                <div
                    class="flex items-center {{ $confirmation ? 'justify-center' : 'justify-between' }} border-b border-dialog-border contrast-more:border-contrast px-5 py-4 md:px-7"
                >
                    @isset($header)
                        {!! $header !!}
                    @elseif($title)
                        <h3 id="{!! $titleId !!}" class="text-lg font-semibold text-dialog-title {{ $confirmation ? 'text-center' : '' }}">{{ $title }}</h3>
                    @endif

                    @if(!$confirmation)
                        <x-ui.icon size="sm" variant="soft" element="button" x-on:click="open = false" aria-label="{{ __('Close dialog', 'sleak') }}" pill>
                            <x-heroicon-o-x-mark />
                        </x-ui.icon>
                    @endif
                </div>
            @endif

            <div x-ref="body" class="flex min-h-0 grow flex-col overflow-y-auto p-5 space-y-default md:p-7 {{ $confirmation ? 'items-center justify-center text-center' : '' }}">
                {{ $slot }}

                @if($confirmation)
                    <div class="flex items-center justify-center gap-default">
                        <x-ui.button variant="outline" color="secondary" x-on:click="handleReject()" type="button">
                            {{ $rejectLabel }}
                        </x-ui.button>

                        <x-ui.button variant="solid" color="primary" x-on:click="handleAccept()" type="button">
                            {{ $acceptLabel }}
                        </x-ui.button>
                    </div>
                @endif
            </div>

            @if(isset($footer))
                <div class="flex items-center justify-end gap-default border-t border-dialog-border contrast-more:border-contrast px-5 py-4 md:px-7">
                    {{ $footer }}
                </div>
            @endif
        </div>
    </div>
</div>
