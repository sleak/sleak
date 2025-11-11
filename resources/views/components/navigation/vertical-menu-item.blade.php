@php
    use Illuminate\Support\Str;

    $controlId = 'vm-' . Str::uuid()->toString();
@endphp

<li 
    class="{{ $item->wrapperClasses }}" 
    @if ($item->hasChildren)
        x-data="{ open: {{ $item->defaultOpen ? 'true' : 'false' }}, isActive: {{ $item->active ? 'true' : 'false' }} }"
    @endif
>
    <div
        class="{{ $item->contentClasses }}"
        @if (! empty($item->contentStyle))
            style="{{ $item->contentStyle }}"
        @endif
        @if ($item->depth === 0)
            x-bind:class="open && !isActive ? '{{ $item->openClasses }}' : ''"
        @endif
    >
        <a
            href="{{ esc_url($item->href) }}"
            class="{{ $item->linkClasses }}"
            @if (! empty($item->target))
                target="{{ esc_attr($item->target) }}"
            @endif
            @if (! empty($item->titleAttribute))
                title="{{ esc_attr($item->titleAttribute) }}"
            @endif
        >
            @if (isset($item->acf) && $item->acf->icon)
                @if ($item->depth === 0)
                    <x-ui.icon size="sm" type="boxed" theme="primary" class="flex-none">
                        @svg($item->acf->icon)
                    </x-ui.icon>
                @else
                    <x-ui.icon size="xs" class="flex-none">
                        @svg($item->acf->icon)
                    </x-ui.icon>
                @endif
            @endif

            <span>{{ $item->label ?? $item->title ?? '' }}</span>
        </a>

        @if ($item->hasChildren)
            <x-ui.icon
                cursor="pointer"
                size="sm"
                class="{{ $item->toggleIconClasses }}"
                role="button"
                tabindex="0"
                x-bind:aria-expanded="open ? 'true' : 'false'"
                aria-controls="{{ $controlId }}"
                @click.stop="open = !open"
                x-on:keydown.enter.prevent="open = !open"
                x-on:keydown.space.prevent="open = !open"
                x-bind:class="isActive ? '{{ $item->toggleActiveClasses }}' : '{{ $item->toggleInactiveClasses }}'"
            >
                <x-heroicon-o-chevron-down x-show="! open" class="size-5" />
                <x-heroicon-o-chevron-up x-show="open" class="size-5" />
            </x-ui.icon>
        @endif
    </div>

    @if ($item->hasChildren)
        <div
            id="{{ $controlId }}"
            x-show="open"
            x-transition:enter="transition ease-out duration-200"
            x-transition:enter-start="opacity-0 -translate-y-1"
            x-transition:enter-end="opacity-100 translate-y-0"
            x-transition:leave="transition ease-in duration-150"
            x-transition:leave-start="opacity-100 translate-y-0"
            x-transition:leave-end="opacity-0 -translate-y-1"
            x-cloak
            class="{{ $item->childrenWrapperClasses }}"
        >
            <ul role="list" class="{{ $item->childrenListClasses }}">
                @foreach ($item->children as $child)
                    @include('components.navigation.vertical-menu-item', ['item' => $child])
                @endforeach
            </ul>
        </div>
    @endif
</li>

