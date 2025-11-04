<div
    x-data="modal"
    data-size="{{ $size }}"
    data-confirmation="{{ $confirmation ? 'true' : 'false' }}"
    {!! $attributes->merge($attr) !!}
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
        tabindex="-1"
        role="dialog"
        aria-labelledby="modal-title"
        class="z-90 fixed inset-0 flex items-center justify-center overflow-y-auto overflow-x-hidden bg-gray-700/75 dark:bg-gray-300/50 backdrop-blur-xs p-4 will-change-auto lg:p-8"
    >
        <div
            x-cloak
            x-show="open"
            x-on:click.away="!confirmation && (open = false)"
            x-transition:enter="transition motion-reduce:transition-none ease-out duration-300"
            x-transition:enter-start="opacity-0 scale-90 -translate-y-full"
            x-transition:enter-end="opacity-100 scale-100 translate-y-0"
            x-transition:leave="transition motion-reduce:transition-none ease-in duration-150"
            x-transition:leave-start="opacity-100 scale-100 translate-y-0"
            x-transition:leave-end="opacity-0 scale-125 translate-y-full"
            role="document"
            class="mx-auto flex w-full flex-col overflow-hidden rounded-xl bg-white shadow-lg will-change-auto contrast-more:ring-1 contrast-more:ring-black"
            x-bind:class="containerClasses"
        >
            @if($title)
                <div
                    class="flex items-center {{ $confirmation ? 'justify-center' : 'justify-between' }} border-b border-zinc-100 contrast-more:border-black px-5 py-4 md:px-7"
                >
                    <h3 id="modal-title" class="text-lg font-semibold {{ $confirmation ? 'text-center' : '' }}">{{ $title }}</h3>

                    @if(!$confirmation)
                        <x-ui.button 
                            theme-type="outline"
                            size="sm"
                            x-on:click="open = false"
                            type="button"
                            aria-label="Close modal"
                        >
                            <x-heroicon-o-x-mark class="size-5" />
                        </x-ui.button>
                    @endif
                </div>
            @endif

            <div class="flex grow flex-col overflow-y-auto p-5 md:p-7 space-y-4 {{ $confirmation ? 'items-center justify-center text-center' : '' }}">
                {{ $slot }}

                @if($confirmation)
                    <div class="flex items-center justify-center gap-3">
                        <x-ui.button 
                            theme-type="outline"
                            theme-color="secondary"
                            x-on:click="handleReject()"
                            type="button"
                        >
                            {{ $rejectLabel }}
                        </x-ui.button>
                        
                        <x-ui.button 
                            theme-type="solid"
                            theme-color="primary"
                            x-on:click="handleAccept()"
                            type="button"
                        >
                            {{ $acceptLabel }}
                        </x-ui.button>
                    </div>
                @endif
            </div>

            @if(isset($footer))
                <div class="flex items-center justify-end gap-3 border-t border-zinc-100 contrast-more:border-black px-5 py-4 md:px-7">
                    {{ $footer }}
                </div>
            @endif
        </div>
    </div>
</div>

