<a {!! $attributes->merge($attr) !!}>
    @if($arrowLeft)
        <x-heroicon-o-arrow-left class="size-4" />
    @endif

    {!! $slot !!}

    @if($arrowRight)
        <x-heroicon-o-arrow-right class="size-4" />
    @endif
</a>

