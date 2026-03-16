<{{ $element }} {!! $attributes->merge($attr) !!}>
    @isset($header)
        <div class="{{ $headerClasses }}">
            {!! $header !!}
        </div>
    @endisset

    @isset($image)
        <div class="{{ $imageWrapperClasses }}">
            {!! $image !!}
        </div>
    @endisset

    <div class="{{ $bodyClasses }}">
        {!! $slot !!}
    </div>

    @isset($footer)
        <div class="{{ $footerClasses }}">
            {!! $footer !!}
        </div>
    @endisset

    @isset($after)
        <div class="{{ $afterClasses }}">
            {!! $after !!}
        </div>
    @endisset
</{{ $element }}>

