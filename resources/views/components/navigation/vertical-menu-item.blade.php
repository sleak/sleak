@php
    use Illuminate\Support\Str;

    $controlId = 'vm-' . Str::uuid()->toString();
@endphp

<li
    class="{{ $item->wrapperClasses }}"
    @if ($item->hasChildren)
        x-data="{ open: {{ $item->defaultOpen ? 'true' : 'false' }}, isActive: {{ $item->active ? 'true' : 'false' }} }"
    @elseif ($item->size !== 'sm')
        x-data="{ isActive: {{ $item->active ? 'true' : 'false' }} }"
    @endif
>
    <div
        class="{{ $item->contentWrapperClasses }}"
        @if ($item->size !== 'sm' && $item->hasChildren)
            x-bind:class="open && !isActive ? '{{ $item->openClasses ?? '' }}' : ''"
        @endif
    >
        @if (isset($item->icon) && $item->icon)
            @if ($item->size !== 'sm')
                <x-ui.icon size="sm" variant="soft" color="page" class="flex-none" aria-hidden="true">
                    @svg($item->icon)
                </x-ui.icon>
            @else
                <x-ui.icon size="xs" class="flex-none" aria-hidden="true">
                    @svg($item->icon)
                </x-ui.icon>
            @endif
        @endif

        <a {!! $item->linkAttributesHtml ?? '' !!}>
            {!! $item->label ?? $item->title ?? '' !!}
        </a>

        @if (! $item->hasChildren)
            <x-ui.icon :size="$item->size !== 'sm' ? 'sm' : 'xs'" :class="$item->arrowIconClasses" aria-hidden="true">
                <x-heroicon-o-arrow-right />
            </x-ui.icon>
        @endif

        @if ($item->hasChildren)
            <x-ui.icon
                element="button"
                class="{{ $item->toggleIconClasses }}"
                x-bind:aria-expanded="open ? 'true' : 'false'"
                aria-controls="{{ $controlId }}"
                x-bind:aria-label="open ? '{{ __('Close submenu', 'sleak') }}' : '{{ __('Open submenu', 'sleak') }}'"
                @click.stop="open = !open"
                x-on:keydown.enter.prevent="open = !open"
                x-on:keydown.space.prevent="open = !open"
                x-bind:class="isActive ? '{{ $item->toggleActiveClasses }}' : '{{ $item->toggleInactiveClasses }}'"
                :variant="$item->size === 'sm' ? 'soft' : 'plain'"
                :pill="true"
                :size="$item->size === 'sm' ? '2xs' : 'sm'"
            >
                <x-heroicon-o-chevron-down x-show="! open" aria-hidden="true" />
                <x-heroicon-o-chevron-up x-show="open" aria-hidden="true" />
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
            x-bind:aria-hidden="open ? 'false' : 'true'"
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
