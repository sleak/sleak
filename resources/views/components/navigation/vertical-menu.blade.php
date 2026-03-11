@if (! empty($items))
    <nav {!! $attributes->merge($attr) !!}>
        <ul {!! $listAttr !!}>
            @foreach ($items as $item)
                @include('components.navigation.vertical-menu-item', ['item' => $item])
            @endforeach
        </ul>
    </nav>
@endif
