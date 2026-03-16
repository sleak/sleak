<{{ $element }} {!! $attributes->merge($attr) !!}>
    <div class="{{ $aspectRatioWrapperClasses }}">
        @isset($image)
            <div class="{{ $imageWrapperClasses }}">
                {!! $image !!}
                
                @if($overlay)
                    <div class="{{ $overlayClasses }}"></div>
                @endif
            </div>
        @endisset

        @isset($controls)
            <div class="{{ $imageControlsClasses }}">
                {!! $controls !!}
            </div>
        @endisset

        <div class="{{ $bodyClasses }}">
            @isset($badge)
                {!! $badge !!}
            @endisset

            <div {!! $slotAttributes !!}>
                {!! $slot !!}
            </div>
        </div>

        @isset($after)
            {!! $after !!}
        @endisset
    </div>
</{{ $element }}>
