@php
    $hasSections = !empty($menuSections);
@endphp

<div {!! $attributes->merge($wrapperAttr) !!} x-data="dropdown()" x-on:keydown.esc.window="close()">
    @isset($trigger)
        {{ $trigger }}
    @else
        <button
            {!! $triggerAttrHtml !!}
            x-on:click="toggle()"
            x-on:keydown.enter.prevent="openWithKeyboard()"
            x-on:keydown.space.prevent="openWithKeyboard()"
            x-on:keydown.down.prevent="openWithKeyboard()"
            x-bind:aria-expanded="isOpen || openedWithKeyboard"
        >
            <span>{!! $triggerLabel !!}</span>

            <x-heroicon-o-chevron-down class="size-4" aria-hidden="true" />
        </button>
    @endisset

    <div
        {!! $menuAttrHtml !!}
        x-cloak
        x-show="isOpen || openedWithKeyboard"
        x-bind:aria-hidden="!(isOpen || openedWithKeyboard)"
        x-transition
        x-trap="openedWithKeyboard"
        x-on:click.outside="close()"
        x-on:keydown.down.prevent="$focus.wrap().next()"
        x-on:keydown.up.prevent="$focus.wrap().previous()"
        x-on:keydown.enter.prevent="$event.target.click()"
        x-on:keydown.space.prevent="$event.target.click()"
    >
        <div class="flex max-h-70 flex-col overflow-y-auto gap-1">
            @if($hasSections)
                @foreach($menuSections as $section)
                    @if(!empty($section['label']))
                        <div class="px-2 pb-1 pt-1">
                            <span class="px-2 text-xs font-semibold uppercase tracking-wide text-gray-500">{{ $section['label'] }}</span>
                        </div>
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
                        <a
                            href="{{ $href ?: '#' }}"
                            @if(!empty($title)) title="{{ $title }}" @endif
                            @if(!empty($target)) target="{{ $target }}" @endif
                            @if(!empty($rel)) rel="{{ $rel }}" @endif
                            @if(!empty($ariaLabel)) aria-label="{{ $ariaLabel }}" @else aria-label="{{ $item['label'] }}" @endif
                            class="flex items-center gap-2 px-4 py-2 text-sm text-gray-900 hover:bg-gray-50 focus-visible:bg-gray-50 focus-visible:outline-none cursor-pointer rounded-md"
                            role="menuitem"
                            tabindex="0"
                        >
                            @if(!empty($item['icon']))
                                <span class="flex size-4 items-center justify-center text-gray-500 flex-shrink-0">
                                    {!! $item['icon'] !!}
                                </span>
                            @endif

                            <span>{!! $item['label'] !!}</span>
                        </a>
                    @endforeach
                @endforeach
            @endif

            @if(!$slot->isEmpty())
                <div class="flex flex-col gap-1" role="none">
                    {{ $slot }}
                </div>
            @endif
        </div>
    </div>
</div>

