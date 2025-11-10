<{!! $element !!} {!! $attributes->merge($attr) !!}>
    <div class="{{ $innerDivClasses }}">
        {!! $slot !!}
    </div>
    
    @isset($badge)
        <div class="absolute -top-2 -right-2 z-10">
            {!! $badge !!}
        </div>
    @endisset
</{!! $element !!}>

