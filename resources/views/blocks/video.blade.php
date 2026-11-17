<x-content.video :src="$src" :aspect-ratio="$aspectRatio" :autoplay="$autoplay" :mute="$mute" :rounded="$rounded" :background="$background" :overlay="$overlay" :poster="$poster" :min-height="$minHeight" :min-height-sm="$minHeightSm" :min-height-md="$minHeightMd" :min-height-lg="$minHeightLg" :min-height-xl="$minHeightXl">
    @if($background)
        <InnerBlocks template="{{ $block->template }}" templateLock="insert" class="!flex min-h-full flex-col items-center justify-center space-y-default" />
    @endif
</x-content.video>