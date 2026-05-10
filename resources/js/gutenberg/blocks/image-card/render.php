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
$linkRoundedClass = $boxed ? 'rounded-lg' : '';

echo Blade::render(
    <<<'BLADE'
    <x-content.image-card
        :aspect-ratio="$aspectRatio"
        :stretch="$stretch"
        :clickable="$clickable"
        :overlay="$overlay"
        :boxed="$boxed"
        :tone="$tone"
        :has-link="$hasLink"
        :class="$className"
    >
        <x-slot name="image">
            @if($imageId)
                <div class="relative h-full w-full min-h-0">
                    <x-content.image :id="$imageId" size="large" :show-caption="false" :fill-container="true" :focal-point="$imageFocalPoint"/>
                </div>
            @endif
        </x-slot>
        
        @if($hasLink)
            <x-slot name="after">
                <a
                    href="{{ $linkHref }}"
                    @if($linkTarget) target="{{ $linkTarget }}" @endif
                    @if($linkRel) rel="{{ $linkRel }}" @endif
                    @if($linkTitle) aria-label="{{ $linkTitle }}" @endif
                    class="pointer-events-auto absolute inset-0 z-20 {{ $linkRoundedClass }} focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-inset focus-visible:ring-primary-200"
                ></a>
            </x-slot>
        @endif
        {!! $content !!}
    </x-content.image-card>
    BLADE,
    [
        'aspectRatio' => $attrs['aspectRatio'] ?? 'landscape',
        'stretch' => $stretchBool,
        'clickable' => !empty($attrs['clickable']),
        'overlay' => ($attrs['overlay'] ?? true) !== false,
        'boxed' => $boxed,
        'tone' => $attrs['tone'] ?? null,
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
