<div {!! $attributes->merge($attr) !!}>
    <{{ $element }} class="flex -mx-2{{ $element === 'ul' ? ' list-none' : '' }}" data-embla-container>
        {!! $slot !!}
    </{{ $element }}>

    @if($showArrows || $showDots || $showProgress)
        <div class="flex justify-between items-center mt-4">
            @if($showDots)
                <div class="flex gap-compact" data-embla-dots="{{ $uniqueId }}"></div>
            @endif

            @if($showProgress)
                <div class="flex-1 max-w-30">
                    <div class="h-2 border-2 border-border-subtle rounded-pill overflow-hidden" data-embla-progress="{{ $uniqueId }}">
                        <div class="h-full bg-inverse rounded-pill transition-all duration-100" style="width: 0%"></div>
                    </div>
                </div>
            @endif

            @if($showArrows)
                <div class="flex gap-compact">
                    <x-ui.icon size="sm" element="button" color="primary" variant="soft" pill class="disabled:opacity-50 disabled:cursor-not-allowed" data-embla-prev="{{ $uniqueId }}" :aria-label="__('Previous slide', 'sleak')">
                        <x-heroicon-o-chevron-left />
                    </x-ui.icon>
                    
                    <x-ui.icon size="sm" element="button" variant="soft" pill class="disabled:opacity-50 disabled:cursor-not-allowed" data-embla-next="{{ $uniqueId }}" :aria-label="__('Next slide', 'sleak')">
                        <x-heroicon-o-chevron-right />
                    </x-ui.icon>
                </div>
            @endif
        </div>
    @endif
</div>

