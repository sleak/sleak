@if (isset($items) && $items)
    <nav {!! $attributes->merge($attr) !!}>
        <ul class="contents">
            @foreach ($items as $item)
            @if ($item->children)
                <li 
                    x-data="{ open: false }"
                    x-id="['menu-dropdown-trigger', 'menu-dropdown-panel']"
                    class="{{ $item->wrapperClasses }}"
                    @click.away="open = false"
                    @keydown.escape.window="open = false"
                >
                    <button
                        type="button"
                        :id="$id('menu-dropdown-trigger')"
                        :aria-controls="$id('menu-dropdown-panel')"
                        :aria-expanded="open ? 'true' : 'false'"
                        @click="open = !open"
                        class="{{ $item->triggerClasses }}"
                    >
                        @if (isset($item->icon) && $item->icon)
                            <x-ui.icon size="xs" type="boxed" :theme="$item->color ?? 'default'">
                                @svg($item->icon)
                            </x-ui.icon>
                        @endif

                        <span>{!! $item->label !!}</span>
                        
                        <span
                            class="{{ $item->toggleIconClasses }}"
                            :class="{ 'rotate-180': open }"
                            aria-hidden="true"
                            data-slot="icon"
                        >
                            <x-heroicon-o-chevron-down class="size-full" />
                        </span>
                    </button>

                    <div class="default">
                        <div
                            :id="$id('menu-dropdown-panel')"
                            x-show="open"
                            x-transition:enter="transition ease-out duration-200"
                            x-transition:enter-start="opacity-0 translate-y-1"
                            x-transition:enter-end="opacity-100 translate-y-0"
                            x-transition:leave="transition ease-in duration-150"
                            x-transition:leave-start="opacity-100 translate-y-0"
                            x-transition:leave-end="opacity-0 translate-y-1"
                            class="{{ $item->dropdownClasses }}"
                            x-cloak
                        >
                            <ul class="{{ $item->dropdownInnerClasses }}">
                                @foreach ($item->children as $child)
                                    <li class="{{ $child->wrapperClasses }}">
                                        <div class="flex-auto">
                                            <a 
                                                href="{{ $child->url }}"
                                                class="{{ $child->triggerClasses }}"
                                            >
                                                @if (isset($child->icon) && $child->icon)
                                                    <x-ui.icon size="sm" type="boxed" :theme="$child->color ?? 'primary'">
                                                        @svg($child->icon)
                                                    </x-ui.icon>
                                                @endif

                                                {{ $child->label }}

                                                <x-ui.icon size="xs" class="{{ $child->indicatorIconClasses }}">
                                                    <x-heroicon-o-chevron-right />
                                                </x-ui.icon>

                                                <span class="absolute inset-0"></span>
                                            </a>
                                        </div>
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                </li>
            @else
                <li class="contents">
                    <a 
                        class="{{ $item->triggerClasses }}"
                        href="{{ $item->url }}"
                    >
                        @if (isset($item->icon) && $item->icon)
                            <x-ui.icon size="xs" type="boxed" :theme="$item->color ?? 'default'">
                                @svg($item->icon)
                            </x-ui.icon>
                        @endif

                        <span>{!! $item->label !!}</span>
                    </a>
                </li>
            @endif
            @endforeach
        </ul>
    </nav>
@endif
