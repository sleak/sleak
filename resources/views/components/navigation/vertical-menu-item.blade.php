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
                <x-ui.icon size="sm" type="boxed" theme="white" class="flex-none">
                    @svg($item->icon)
                </x-ui.icon>
            @else
                <x-ui.icon size="xs" class="flex-none">
                    @svg($item->icon)
                </x-ui.icon>
            @endif
        @endif

        <span>{!! $item->label ?? $item->title ?? '' !!}</span>

        @if (! $item->hasChildren)
            <x-ui.icon :size="$item->size !== 'sm' ? 'sm' : 'xs'" :class="$item->arrowIconClasses">
                <x-heroicon-o-arrow-right />
            </x-ui.icon>
        @endif

        <a {!! $item->linkAttributesHtml ?? '' !!}>
            <span class="sr-only">{!! $item->label ?? $item->title ?? '' !!}</span>
        </a>

        @if ($item->hasChildren)
            <x-ui.icon
                element="button"
                class="{{ $item->toggleIconClasses }}"
                x-bind:aria-expanded="open ? 'true' : 'false'"
                aria-controls="{{ $controlId }}"
                @click.stop="open = !open"
                x-on:keydown.enter.prevent="open = !open"
                x-on:keydown.space.prevent="open = !open"
                x-bind:class="isActive ? '{{ $item->toggleActiveClasses }}' : '{{ $item->toggleInactiveClasses }}'"
                :type="$item->size === 'sm' ? 'boxed' : 'default'"
                :pill="true"
                :size="$item->size === 'sm' ? '2xs' : 'sm'"
            >
                <x-heroicon-o-chevron-down x-show="! open" />
                <x-heroicon-o-chevron-up x-show="open" />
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