<{!! $element !!} {!! $attributes->merge($attr) !!}>
    @if(isset($icon))
        {!! $icon !!}
    @endif
    
    {!! $slot !!}
</{!! $element !!}>
