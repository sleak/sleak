<div {!! $attributes->merge($attr) !!}>
    <div class="{{ $containerClasses }}" data-embla-container>
        @if($images)
            @foreach($images as $index => $slide)
                <div class="flex-[0_0_100%] min-w-0 px-2">
                    <a href="{{ $slide['full_src'] ?? '#' }}" @if($lightbox) data-lightbox-item @endif class="block rounded-default overflow-hidden">
                        <x-content.image
                            :id="$slide['id'] ?? null"
                            :url="$slide['src'] ?? null"
                            :alt="$slide['alt'] ?? ''"
                            :aspect-ratio="$imageAspectRatio"
                            size="large"
                            :loading="($aspectRatio === 'auto' && $index === 0) ? 'eager' : 'lazy'"
                            class="rounded-default border border-border-subtle"
                        />
                    </a>
                </div>
            @endforeach
        @else
            <div class="flex-[0_0_100%] min-w-0 px-2">
                <div class="{{ $aspectRatioWrapperClasses }}">
                    <div class="w-full h-full min-h-70 bg-muted flex items-center rounded-large justify-center">
                        <x-ui.icon size="xl">
                            <x-heroicon-o-photo class="text-muted"/>
                        </x-ui.icon>
                    </div>
                </div> 
            </div>
        @endif
    </div>

    @if(($showArrows) || $showProgress)
        <div class="flex justify-between items-center mt-4">
            @if($showProgress)
                <div class="flex-1 max-w-30">
                    <div class="h-2 border-2 border-border-subtle rounded-pill overflow-hidden" data-embla-progress="{{ $uniqueId }}">
                        <div class="h-full bg-inverse rounded-pill transition-all duration-100 motion-reduce:transition-none" style="width: 0%"></div>
                    </div>
                </div>
            @endif

            @if($showArrows)
                <div class="flex gap-compact">
                    <x-ui.icon size="sm" element="button" color="primary" variant="soft" pill class="disabled:opacity-50 disabled:cursor-not-allowed" data-embla-prev="{{ $uniqueId }}" :aria-label="__('Previous slide', 'sleak')">
                        <x-heroicon-o-chevron-left />
                    </x-ui.icon>

                    <x-ui.icon size="sm" element="button" color="neutral" variant="soft" pill class="disabled:opacity-50 disabled:cursor-not-allowed" data-embla-next="{{ $uniqueId }}" :aria-label="__('Next slide', 'sleak')">
                        <x-heroicon-o-chevron-right />
                    </x-ui.icon>
                </div>
            @endif
        </div>
    @endif
</div>
