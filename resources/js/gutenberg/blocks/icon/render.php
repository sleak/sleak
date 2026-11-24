<?php

use Illuminate\Support\Facades\Blade;

// Determine element type (link takes precedence)
$isLink = !empty($attributes['link']['href']) || !empty($attributes['link']['url']);
$element = $isLink ? 'a' : ($attributes['element'] ?? 'div');

// Get icon name
$iconName = $attributes['iconName'] ?? '';

echo Blade::render('
    <x-ui.icon
        :size="$attributes->size ?? \'md\'"
        :variant="$attributes->variant ?? \'plain\'"
        :color="$attributes->color ?? \'neutral\'"
        :pill="$attributes->pill ?? false"
        :cursor="$attributes->cursor ?? false"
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
        'link' => $attributes['link'] ?? [],
        'iconName' => $iconName,
    ]
);

