<{{ $element }} {!! $attributes->merge($attr) !!}>
    {!! $slot !!}

    @if($darkModeBackgroundImage)
        <style>
            @media (prefers-color-scheme: dark) {
                [data-segment-id="{{ $segmentId }}"] {
                    background-image: var(--background-image-dark) !important;
                }
            }
        </style>
    @endif
</{{ $element }}>
