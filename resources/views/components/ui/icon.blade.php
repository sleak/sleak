<{!! $element !!} {!! $attributes->merge($attr) !!}>
    <div class="{{ $innerDivClasses }}">
        {!! $slot !!}
    </div>
    
    @isset($badge)
        <div class="absolute -top-1 -right-1 z-10">
            {!! $badge !!}
        </div>
    @endisset
</{!! $element !!}>

