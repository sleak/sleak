<div {!! $attributes->merge($attr) !!}>
    <{{ $element }} class="flex -mx-2{{ $element === 'ul' ? ' list-none' : '' }}" data-embla-container>
        {!! $slot !!}
    </{{ $element }}>

    @if($showArrows || $showDots || $showProgress)
        <div class="flex justify-between items-center mt-4">
            @if($showDots)
                <div class="flex gap-2" data-embla-dots="{{ $uniqueId }}"></div>
            @endif

            @if($showProgress)
                <div class="flex-1 max-w-30">
                    <div class="h-2 border-2 border-gray-200 rounded-full overflow-hidden" data-embla-progress="{{ $uniqueId }}">
                        <div class="h-full bg-gray-900 rounded-full transition-all duration-100" style="width: 0%"></div>
                    </div>
                </div>
            @endif

            @if($showArrows)
                <div class="flex gap-2">
                    <x-ui.icon size="sm" element="button" theme="primary" type="boxed" pill class="disabled:opacity-50 disabled:cursor-not-allowed" data-embla-prev="{{ $uniqueId }}" :aria-label="__('Previous slide', 'sleak')">
                        <x-heroicon-o-chevron-left class="w-5 h-5" />
                    </x-ui.icon>
                    
                    <x-ui.icon size="sm" element="button" type="boxed" pill class="disabled:opacity-50 disabled:cursor-not-allowed" data-embla-next="{{ $uniqueId }}" :aria-label="__('Next slide', 'sleak')">
                        <x-heroicon-o-chevron-right class="w-5 h-5" />
                    </x-ui.icon>
                </div>
            @endif
        </div>
    @endif
</div>

