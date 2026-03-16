@if($hasLink)
    <a {!! $linkAttributes !!}>
@endif
    @if($caption || $figureClass)
        <figure {!! $figureAttributes !!}>
    @endif
        @if($aspectRatioWrapperClasses)
            <div class="{{ $aspectRatioWrapperClasses }}">
                {!! $imageMarkup !!}
            </div>
        @else
            {!! $imageMarkup !!}
        @endif

        @if($caption)
            <figcaption>{!! $caption !!}</figcaption>
        @endif
    @if($caption || $figureClass)
        </figure>
    @endif
@if($hasLink)
    </a>
@endif
