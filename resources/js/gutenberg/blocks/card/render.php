<?php

use App\PostTypes\Panels\Support\Link;
use Illuminate\Support\Facades\Blade;

$attrs = (array) $attributes;
$link = $attrs['link'] ?? [];
$href = $link['href'] ?? ($link['url'] ?? '');
$panel = Link::target($link);
$hasLink = !empty($href) || $panel !== null;

$linkHref = !empty($href) ? esc_url($href) : '';
$linkTarget = !empty($link['target']) ? (string) $link['target'] : null;
$linkRel = !empty($link['rel']) ? (string) $link['rel'] : null;
$linkTitle = !empty($link['title']) ? (string) $link['title'] : null;
$panelTrigger = $panel ? Link::triggerAttribute($panel) : '';
$panelLabel = '';

if ($panel) {
    $panelLabel = trim((string) ($panel->title ?? ''));

    if ($panelLabel === '') {
        $panelLabel = __('Open panel', 'sleak');
    }
}

$imageId = isset($attrs['imageId']) ? (int) $attrs['imageId'] : 0;

$imageFocalPoint = $attrs['imageFocalPoint'] ?? null;
if (! is_array($imageFocalPoint) || $imageFocalPoint === []) {
    $imageFocalPoint = null;
}

$stretchBool = !empty($attrs['stretch']);
$boxed = array_key_exists('boxed', $attrs) ? !empty($attrs['boxed']) : true;
$linkRoundedClass = $boxed ? 'rounded-large' : 'rounded-none';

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

        @if($panelTrigger)
            <x-slot name="after">
                <button
                    type="button"
                    {!! $panelTrigger !!}
                    aria-label="{{ $panelLabel }}"
                    class="pointer-events-auto absolute inset-0 z-20 cursor-pointer {{ $linkRoundedClass }} focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-inset focus-visible:ring-accent"
                ></button>
            </x-slot>
        @elseif($linkHref)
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
                    class="pointer-events-auto absolute inset-0 z-20 {{ $linkRoundedClass }} focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-inset focus-visible:ring-accent"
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
        'panelTrigger' => $panelTrigger,
        'panelLabel' => $panelLabel,
        'content' => $content,
    ]
);
