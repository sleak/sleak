<div
    x-data="modal"
    data-size="{{ $size }}"
    {!! $attributes->merge($attr) !!}
>
    {{ $trigger ?? '' }}

    <div
        x-ref="backdrop"
        x-cloak
        x-show="open"
        x-transition:enter="transition ease-out duration-300"
        x-transition:enter-start="opacity-0"
        x-transition:enter-end="opacity-100"
        x-transition:leave="transition ease-in duration-200"
        x-transition:leave-start="opacity-100"
        x-transition:leave-end="opacity-0"
        x-on:keydown.esc.prevent="open = false"
        x-effect="if (open) { setTimeout(() => $refs.backdrop?.focus(), 550) }"
        tabindex="-1"
        role="dialog"
        aria-labelledby="modal-title"
        class="z-90 fixed inset-0 flex items-center justify-center overflow-y-auto overflow-x-hidden bg-gray-700/75 dark:bg-gray-300/50 backdrop-blur-xs p-4 will-change-auto lg:p-8"
    >
        <div
            x-cloak
            x-show="open"
            x-on:click.away="open = false"
            x-transition:enter="transition ease-out duration-300"
            x-transition:enter-start="opacity-0 scale-90 -translate-y-full"
            x-transition:enter-end="opacity-100 scale-100 translate-y-0"
            x-transition:leave="transition ease-in duration-150"
            x-transition:leave-start="opacity-100 scale-100 translate-y-0"
            x-transition:leave-end="opacity-0 scale-125 translate-y-full"
            role="document"
            class="mx-auto flex w-full flex-col overflow-hidden rounded-xl bg-white shadow-lg will-change-auto dark:bg-zinc-900 dark:text-zinc-100"
            x-bind:class="containerClasses"
        >
            @if($title)
                <div
                    class="flex items-center justify-between border-b border-zinc-100 px-5 py-4 dark:border-zinc-800 md:px-7"
                >
                    <h3 id="modal-title" class="text-lg font-semibold">{{ $title }}</h3>

                    <button
                        x-on:click="open = false"
                        type="button"
                        class="inline-flex items-center justify-center gap-2 rounded-lg border border-zinc-200 bg-white px-3 py-2 text-xs font-semibold leading-5 text-zinc-800 hover:border-zinc-300 hover:text-zinc-900 hover:shadow-xs focus:ring-zinc-300/25 active:border-zinc-200 active:shadow-none dark:border-zinc-700 dark:bg-transparent dark:text-zinc-300 dark:hover:border-zinc-600 dark:hover:text-zinc-200 dark:focus:ring-zinc-600/50 dark:active:border-zinc-700"
                        aria-label="Close modal"
                    >
                        <x-heroicon-o-x-mark class="size-5" />
                    </button>
                </div>
            @endif

            <div class="flex grow flex-col overflow-y-auto p-5 md:p-7">
                {{ $slot }}
            </div>

            @isset($footer)
                <div class="flex items-center justify-end gap-3 border-t border-zinc-100 px-5 py-4 dark:border-zinc-700/50 md:px-7">
                    {{ $footer }}
                </div>
            @endisset
        </div>
    </div>
</div>

