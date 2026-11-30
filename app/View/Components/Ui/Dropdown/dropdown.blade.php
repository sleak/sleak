@php
    $hasSections = !empty($menuSections);
@endphp

<div {!! $attributes->merge($wrapperAttr) !!} x-data="dropdown()" x-on:keydown.esc.window="close()">
    <div x-trap.noautofocus="openedWithKeyboard">
        @isset($trigger)
            {{ $trigger }}
        @else
            <button
                {!! $triggerAttrHtml !!}
                x-on:click="toggle()"
                x-on:keydown.enter.prevent="(isOpen || openedWithKeyboard) ? toggle() : openWithKeyboard()"
                x-on:keydown.space.prevent="(isOpen || openedWithKeyboard) ? toggle() : openWithKeyboard()"
                x-on:keydown.down.prevent="openWithKeyboard()"
                x-bind:aria-expanded="isOpen || openedWithKeyboard"
            >
                <span>{!! $triggerLabel !!}</span>

                <x-heroicon-o-chevron-down class="size-4 text-dropdown-chevron contrast-more:text-contrast" aria-hidden="true" />
            </button>
        @endisset

        <div
            x-ref="menu"
            {!! $menuAttrHtml !!}
            x-cloak
            x-show="isOpen || openedWithKeyboard"
            x-bind:aria-hidden="!(isOpen || openedWithKeyboard)"
            x-transition:enter="transition ease-out duration-150 motion-reduce:transition-none"
            x-transition:enter-start="opacity-0"
            x-transition:enter-end="opacity-100"
            x-transition:leave="transition ease-in duration-150 motion-reduce:transition-none"
            x-transition:leave-start="opacity-100"
            x-transition:leave-end="opacity-0"
            x-on:click.outside="close()"
            x-on:keydown.down.prevent="$focus.wrap().next()"
            x-on:keydown.up.prevent="$focus.wrap().previous()"
            x-on:keydown.enter.prevent="$event.target.click()"
            x-on:keydown.space.prevent="$event.target.click()"
        >
        <ul class="flex max-h-70 flex-col overflow-y-auto gap-subtle">
            @if($hasSections)
                @foreach($menuSections as $section)
                    @if(!empty($section['label']))
                        <li role="none" aria-hidden="true" class="px-2 pb-1 pt-1">
                            <span class="px-2 text-xs font-bold uppercase tracking-wide text-muted">{{ $section['label'] }}</span>
                        </li>
                    @endif

                    @foreach($section['items'] as $item)
                        @php
                            $link = $item['link'] ?? [];
                            $href = $link['href'] ?? ($link['url'] ?? '#');
                            $title = $link['title'] ?? null;
                            $target = $link['target'] ?? null;
                            $rel = $link['rel'] ?? null;
                            $ariaLabel = $link['aria-label'] ?? ($link['ariaLabel'] ?? null);
                        @endphp
                        
                        <li>
                            <a
                                href="{{ $href ?: '#' }}"
                                @if(!empty($title)) title="{{ $title }}" @endif
                                @if(!empty($target)) target="{{ $target }}" @endif
                                @if(!empty($rel)) rel="{{ $rel }}" @endif
                                @if(!empty($ariaLabel)) aria-label="{{ $ariaLabel }}" @else aria-label="{{ $item['label'] }}" @endif
                                class="flex items-center gap-compact px-4 py-2 text-base text-primary hover:bg-page hover:bg-subtle focus-visible:bg-page focus-visible:bg-inverse focus-visible:outline-none cursor-pointer rounded-subtle"
                                role="menuitem"
                                tabindex="0"
                            >
                                @if(!empty($item['icon']))
                                    <span class="flex size-4 items-center justify-center text-dropdown-icon flex-shrink-0">
                                        {!! $item['icon'] !!}
                                    </span>
                                @endif

                                <span>{{ $item['label'] }}</span>
                            </a>
                        </li>
                    @endforeach
                @endforeach
            @endif

            @if(!$slot->isEmpty())
                <li role="none" class="flex flex-col gap-subtle">
                    {{ $slot }}
                </li>
            @endif
        </ul>
    </div>
    </div>
</div>

