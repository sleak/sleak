<?php

use Illuminate\Support\Facades\Blade;

$attrs = (array) $attributes;
$link = $attrs['link'] ?? [];
$href = $link['href'] ?? ($link['url'] ?? '');
$hasLink = !empty($href);

$linkHref = $hasLink ? esc_url($href) : '';
$linkTarget = !empty($link['target']) ? (string) $link['target'] : null;
$linkRel = !empty($link['rel']) ? (string) $link['rel'] : null;
$linkTitle = !empty($link['title']) ? (string) $link['title'] : null;

$imageId = isset($attrs['imageId']) ? (int) $attrs['imageId'] : 0;

$imageFocalPoint = $attrs['imageFocalPoint'] ?? null;
if (! is_array($imageFocalPoint) || $imageFocalPoint === []) {
    $imageFocalPoint = null;
}

$stretchBool = !empty($attrs['stretch']);
$boxed = array_key_exists('boxed', $attrs) ? !empty($attrs['boxed']) : true;
$linkRoundedClass = $boxed ? 'rounded-xl' : 'rounded-none';

$aspectRatioRaw = isset($attrs['aspectRatio']) ? trim((string) $attrs['aspectRatio']) : '';
$aspectRatioForCard = $aspectRatioRaw !== '' ? $aspectRatioRaw : null;

echo Blade::render(
    <<<'BLADE'
    <x-content.card
        :image-aspect-ratio="$aspectRatioForCard"
        :stretch="$stretch"
        :clickable="$clickable"
        :theme-color="$themeColor"
        :boxed="$boxed"
        :size="$size"
        :tone="$tone"
        :has-link="$hasLink"
        :class="$className"
    >
        <x-slot name="image">
            @if($imageId)
                <x-content.image
                    :id="$imageId"
                    size="large"
                    :show-caption="false"
                    :fill-container="true"
                    :focal-point="$imageFocalPoint"
                />
            @endif
        </x-slot>

        @if($hasLink)
            <x-slot name="after">
                <a
                    href="{{ $linkHref }}"
                    @if($linkTarget) target="{{ $linkTarget }}" @endif
                    @if($linkRel) rel="{{ $linkRel }}" @endif
                    @if($linkTitle)
                        aria-label="{{ $linkTitle }}"
                    @else
                        aria-hidden="true"
                    @endif
                    class="pointer-events-auto absolute inset-0 z-20 {{ $linkRoundedClass }} focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-inset focus-visible:ring-primary-500"
                ></a>
            </x-slot>
        @endif
        {!! $content !!}
    </x-content.card>
    BLADE,
    [
        'aspectRatioForCard' => $aspectRatioForCard,
        'stretch' => $stretchBool,
        'boxed' => $boxed,
        'clickable' => ! empty($attrs['clickable']),
        'themeColor' => $attrs['themeColor'] ?? null,
        'tone' => $attrs['tone'] ?? null,
        'size' => $attrs['size'] ?? 'md',
        'className' => $attrs['className'] ?? null,
        'imageId' => $imageId,
        'imageFocalPoint' => $imageFocalPoint,
        'hasLink' => $hasLink,
        'linkHref' => $linkHref,
        'linkTarget' => $linkTarget,
        'linkRel' => $linkRel,
        'linkTitle' => $linkTitle,
        'linkRoundedClass' => $linkRoundedClass,
        'content' => $content,
    ]
);
