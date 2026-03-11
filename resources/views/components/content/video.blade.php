<div
    {!! $attributes->merge($attr) !!}
    @if($hasVideo && ($isBackground || $videoType === 'youtube'))
        x-data="video(@js($videoConfig))"
        @if($isBackground)
            x-on:video-toggle="toggleVideo()"
        @endif
    @endif
>
    @if($hasVideo)
        <div class="{{ $videoWrapperClasses }}">
            @if($videoType === 'youtube')
                <div {!! $playerAttributes !!}></div>
            @else
                <video {!! $playerAttributes !!}>
                    <source src="{{ $resolvedVideoUrl }}" type="video/mp4">
                </video>
            @endif
        </div>
    @endif

    @if($isBackground && $slot->isNotEmpty())
        <div class="relative z-10 flex w-full min-h-full flex-col items-center justify-center">
            {!! $slot ?? '' !!}
        </div>
    @endif

    @if($hasVideo && $isBackground)
        @isset($controls)
            {!! $controls !!}
        @else
            <div class="absolute bottom-4 right-4 z-20 pointer-events-auto">
                <x-ui.video-play-toggle />
            </div>
        @endisset
    @endif
</div>
