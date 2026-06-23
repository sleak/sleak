@if($hasLink)
    <a {!! $linkAttributes !!}>
@endif
    @if($caption || $figureClass)
        <figure {!! $figureAttributes !!}>
    @endif
        {!! $imageMarkup !!}

        @if($caption)
            <figcaption {!! $captionFigcaptionAttributes !!}>{!! $caption !!}</figcaption>
        @endif
    @if($caption || $figureClass)
        </figure>
    @endif
@if($hasLink)
    </a>
@endif
