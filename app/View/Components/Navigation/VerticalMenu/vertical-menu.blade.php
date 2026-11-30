@if (! empty($items))
    <nav {!! $attributes->merge($attr) !!}>
        <ul {!! $listAttr !!}>
            @foreach ($items as $item)
                <x-navigation.vertical-menu-item :item="$item" />
            @endforeach
        </ul>
    </nav>
@endif
