@if ($pagi->hasPages())
    <nav class="my-8" aria-label="{!! __('Pagination', 'sleak') !!}">
        <ul class="flex shrink-0 items-center justify-center gap-2 text-sm font-medium">
            @if (! $pagi->onFirstPage())
                <li class="mr-1">
                    <x-ui.link
                        arrow="left"
                        size="lg"
                        :link="[
                            'href' => $pagi->previousPageUrl(),
                            'rel' => 'prev',
                            'title' => __('Previous page'),
                        ]"
                        aria-label="{{ __('Previous page') }}"
                    >
                        {{ __('Previous') }}
                    </x-ui.link>
                </li>
            @endif

            @foreach ($pagi->elements() as $element)
                @if (is_string($element))
                    <li>
                        <span class="flex size-6 items-center justify-center rounded-radius px-1 text-on-surface dark:text-on-surface-dark" aria-hidden="true">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-5">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M6.75 12a.75.75 0 1 1-1.5 0 .75.75 0 0 1 1.5 0Zm6 0a.75.75 0 1 1-1.5 0 .75.75 0 0 1 1.5 0Zm6 0a.75.75 0 1 1-1.5 0 .75.75 0 0 1 1.5 0Z" />
                            </svg>
                            <span class="sr-only">{{ __('More pages') }}</span>
                        </span>
                    </li>
                @endif

                @if (is_array($element))
                    @foreach ($element as $page => $url)
                        <li class="mx-1">
                            @if ($page == $pagi->currentPage())
                                <x-ui.badge
                                    theme-color="primary"
                                    aria-current="page"
                                    aria-label="{{ __('Page', 'sleak') }} {{ $page }}"
                                >{{ $page }}</x-ui.badge>
                            @else
                                <x-ui.link
                                    href="{{ $url }}"
                                    aria-label="{{ __('Page', 'sleak') }} {{ $page }}"
                                >
                                    {{ $page }}
                                </x-ui.link>
                            @endif
                        </li>
                    @endforeach
                @endif
            @endforeach

            @if ($pagi->hasMorePages())
                <li class="ml-1">
                    <x-ui.link
                        arrow="right"
                        size="lg"
                        :link="[
                            'href' => $pagi->nextPageUrl(),
                            'rel' => 'next',
                            'title' => __('Next page'),
                        ]"
                        aria-label="{{ __('Next page', 'sleak') }}"
                    >
                        {{ __('Next') }}
                    </x-ui.link>
                </li>
            @endif
        </ul>
    </nav>
@endif