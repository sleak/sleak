@if (isset($items) && $items)
    <div {!! $attributes->merge($attr) !!}>
        @foreach ($items as $item)
            @if ($item->children)
                <div 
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
                        @if (isset($item->acf) && $item->acf->icon)
                            <x-ui.icon size="xs">
                                @svg($item->acf->icon)
                            </x-ui.icon>   
                        @endif

                        <span>{!! $item->label !!}</span>
                        
                        <svg 
                            class="{{ $item->toggleIconClasses }}"
                            :class="{ 'rotate-180': open }"
                            viewBox="0 0 20 20" 
                            fill="currentColor" 
                            aria-hidden="true" 
                            data-slot="icon"
                        >
                            <path fill-rule="evenodd" d="M5.22 8.22a.75.75 0 0 1 1.06 0L10 11.94l3.72-3.72a.75.75 0 1 1 1.06 1.06l-4.25 4.25a.75.75 0 0 1-1.06 0L5.22 9.28a.75.75 0 0 1 0-1.06Z" clip-rule="evenodd" />
                        </svg>
                    </button>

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
                        <div class="{{ $item->dropdownInnerClasses }}">
                            @foreach ($item->children as $child)
                                <div class="{{ $child->wrapperClasses }}">
                                    <div class="flex-auto">
                                        <a 
                                            href="{{ $child->url }}"
                                            class="{{ $child->triggerClasses }}"
                                        >
                                            @if (isset($item->acf) && $item->acf->icon)
                                                <x-ui.icon size="sm" type="boxed" theme="primary">
                                                    @svg($item->acf->icon)
                                                </x-ui.icon>   
                                            @endif

                                            {{ $child->label }}

                                            <x-ui.icon size="xs" class="{{ $child->indicatorIconClasses }}">
                                                <x-heroicon-o-chevron-right />
                                            </x-ui.icon>

                                            <span class="absolute inset-0"></span>
                                        </a>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            @else
                <a 
                    class="{{ $item->triggerClasses }}"
                    href="{{ $item->url }}"
                >
                    @if (isset($item->acf) && $item->acf->icon)
                        <x-ui.icon size="xs">
                            @svg($item->acf->icon)
                        </x-ui.icon>   
                    @endif

                    <span>{!! $item->label !!}</span>
                </a>
            @endif
        @endforeach
    </div>
@endif
