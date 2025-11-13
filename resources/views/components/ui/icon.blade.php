<{!! $element !!} {!! $attributes->merge($attr) !!}>
    <div class="{{ $innerDivClasses }}">
        {!! $slot !!}
    </div>
    
    @isset($badge)
        <div class="absolute -top-1 -right-2 z-10 leading-0">
            {!! $badge !!}
        </div>
    @endisset
</{!! $element !!}>

