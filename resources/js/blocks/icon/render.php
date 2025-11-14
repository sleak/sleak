<?php

use Illuminate\Support\Facades\Blade;

// Determine element type (link takes precedence)
$isLink = !empty($attributes['link']['href']) || !empty($attributes['link']['url']);
$element = $isLink ? 'a' : ($attributes['element'] ?? 'div');

// Build link array for component
$link = [];
if ($isLink) {
    $link = [
        'href' => $attributes['link']['href'] ?? $attributes['link']['url'] ?? '',
        'title' => $attributes['link']['title'] ?? '',
        'target' => $attributes['link']['target'] ?? '',
        'rel' => $attributes['link']['rel'] ?? '',
        'download' => $attributes['link']['download'] ?? '',
    ];
}

// Get icon name
$iconName = $attributes['iconName'] ?? '';

echo Blade::render('
    <x-ui.icon
        :size="$attributes->size ?? \'md\'"
        :type="$attributes->type ?? false"
        :theme="$attributes->theme ?? false"
        :pill="$attributes->pill ?? false"
        :cursor="$attributes->cursor ?? false"
        :rotate="$attributes->rotate ?? false"
        :element="$element"
        :link="$link"
        :class="$attributes->className ?? \'\'"
    >
        @if($iconName)
            @svg($iconName, $attributes->class)
        @endif
    </x-ui.icon>
    ', 
    [
        'attributes' => (object) $attributes,
        'element' => $element,
        'link' => $link,
        'iconName' => $iconName,
    ]
);

