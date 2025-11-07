<{!! $element !!} {!! $attributes->merge($attr) !!}>
    @if($chevronLeft)
        <x-heroicon-o-chevron-left class="size-4" />
    @endif
    
    {!! $slot !!}

    @if($chevronRight)
        <x-heroicon-o-chevron-right class="size-4" />
    @endif
</{!! $element !!}>
