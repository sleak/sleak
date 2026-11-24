<?php

use App\PostTypes\Panels\Support\Link;
use Illuminate\Support\Facades\Blade;

$attrs = (array) $attributes;
$link = $attrs['link'] ?? [];
$href = $link['href'] ?? ($link['url'] ?? '');
$panel = Link::target($link);
$after = '';
$overlayClass = 'pointer-events-auto absolute inset-0 z-20 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-inset focus-visible:ring-accent rounded-default';

if ($panel) {
    $panelLabel = trim((string) ($panel->title ?? ''));

    if ($panelLabel === '') {
        $panelLabel = __('Open panel', 'sleak');
    }

    $after = '<button type="button" ' . Link::triggerAttribute($panel) . ' aria-label="' . esc_attr($panelLabel) . '" class="' . $overlayClass . ' cursor-pointer"></button>';
} elseif (!empty($href)) {
    $target = !empty($link['target']) ? ' target="' . esc_attr($link['target']) . '"' : '';
    $rel = !empty($link['rel']) ? ' rel="' . esc_attr($link['rel']) . '"' : '';
    $ariaLabel = !empty($link['title']) ? ' aria-label="' . esc_attr((string) $link['title']) . '"' : '';
    $after = '<a href="' . esc_url($href) . '"' . $target . $rel . $ariaLabel . ' class="' . $overlayClass . '"></a>';
}

$imageId = isset($attrs['imageId']) ? (int) $attrs['imageId'] : 0;

$mediaType = ($attrs['mediaType'] ?? 'image') === 'icon' ? 'icon' : 'image';
$stretchBool = !empty($attrs['stretch']);

$imageAspectRaw = isset($attrs['imageAspectRatio']) ? trim((string) $attrs['imageAspectRatio']) : '';
$aspectRatioForImage = null;

if ($mediaType === 'image' && !$stretchBool && $imageAspectRaw !== '') {
    $aspectRatioForImage = $imageAspectRaw;
}

$iconName = $attrs['iconName'] ?? '';
$iconSize = $attrs['iconSize'] ?? 'md';
$iconVariant = $attrs['iconVariant'] ?? 'plain';
$iconColor = $attrs['iconColor'] ?? 'neutral';
$iconPill = !empty($attrs['iconPill']);
$iconFillSlot = !empty($attrs['iconFillSlot']);
$iconFillActive = $mediaType === 'icon' && $iconFillSlot && $iconVariant === 'plain';

$iconLink = [
    'href' => false,
    'title' => false,
    'target' => false,
    'rel' => false,
    'download' => false,
];


$imageFocalPoint = $attrs['imageFocalPoint'] ?? null;
if (! is_array($imageFocalPoint) || $imageFocalPoint === []) {
    $imageFocalPoint = null;
}

$showBodyTrail = ! empty($attrs['arrow']) && ($attrs['imageDirection'] ?? 'left') === 'left';

echo Blade::render(
    <<<'BLADE'
    <x-content.media
        :theme-color="$themeColor"
        :size="$size"
        :align="$align"
        :image-direction="$imageDirection"
        :stretch="$stretch"
        :clickable="$clickable"
        :has-link="$hasLink"
        :class="$className"
    >
        <x-slot name="image">
            @if($mediaType === 'icon')
                @if($iconFillActive)
                    <div class="h-full w-full min-h-0 flex items-center aspect-square">
                        @if($iconName !== '')
                            @svg($iconName, '')
                        @endif
                    </div>
                @else
                    <div class="flex h-full w-full min-h-0 items-center justify-center aspect-square">
                        <x-ui.icon :size="$iconSize" :variant="$iconVariant" :color="$iconColor" :pill="$iconPill" :cursor="false" element="div" :link="$iconLink" :class="false">
                            @if($iconName !== '')
                                @svg($iconName, '')
                            @endif
                        </x-ui.icon>
                    </div>
                @endif
            @elseif($imageId)
                <x-content.image :id="$imageId" size="large" :show-caption="false" :fill-container="$stretch" :figure-class="$stretch ? 'stretch' : null" :aspect-ratio="$aspectRatioForImage" :focal-point="$imageFocalPoint"/>
            @endif
        </x-slot>
        {!! $content !!}
        @if($showBodyTrail)
            <x-slot name="bodyTrail">
                <span class="text-current" aria-hidden="true">
                    <x-heroicon-o-arrow-right class="size-6 shrink-0 fill-current" />
                </span>
            </x-slot>
        @endif
        <x-slot name="after">{!! $after !!}</x-slot>
    </x-content.media>
    BLADE,
    [
        'themeColor' => $attrs['themeColor'] ?? null,
        'size' => $attrs['size'] ?? 'md',
        'align' => $attrs['verticalAlign'] ?? false,
        'hasLink' => $panel !== null || ! empty($href),
        'imageDirection' => $attrs['imageDirection'] ?? 'left',
        'stretch' => $stretchBool,
        'clickable' => !empty($attrs['clickable']),
        'showBodyTrail' => $showBodyTrail,
        'className' => $attrs['className'] ?? null,
        'imageId' => $imageId,
        'content' => $content,
        'after' => $after,
        'mediaType' => $mediaType,
        'aspectRatioForImage' => $aspectRatioForImage,
        'iconName' => $iconName,
        'iconSize' => $iconSize,
        'iconVariant' => $iconVariant,
        'iconColor' => $iconColor,
        'iconPill' => $iconPill,
        'iconLink' => $iconLink,
        'iconFillActive' => $iconFillActive,
        'imageFocalPoint' => $imageFocalPoint,
    ]
);
