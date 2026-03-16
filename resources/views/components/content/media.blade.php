<{{ $element }} {!! $attributes->merge($attr) !!}>
    @isset($image)
        <div class="{{ $imageWrapperClasses }}">
            <div class="{{ $imageInnerWrapperClasses }}">
                {!! $image !!}
            </div>
        </div>
    @endisset

    <div class="{{ $bodySizeClasses }}">
        {!! $slot !!}
    </div>

    @isset($after)
        <div class="{{ $afterClasses }}">
            {!! $after !!}
        </div>
    @endisset
</{{ $element }}>

