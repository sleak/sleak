@if (! empty($items))
    <nav {!! $attributes->merge($attr) !!}>
        <ul role="list" class="flex flex-col space-y-2">
            @foreach ($items as $item)
                @include('components.navigation.vertical-menu-item', ['item' => $item])
            @endforeach
        </ul>
    </nav>
@endif

