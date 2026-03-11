<?php

use Illuminate\Support\Facades\Blade;

// Map buttonType to type if type is not set
$buttonType = !empty($attributes['type']) ? $attributes['type'] : (!empty($attributes['buttonType']) ? $attributes['buttonType'] : null);

// Get label - use content if available (from saved HTML), otherwise use label attribute
$buttonLabel = !empty($content) ? $content : (!empty($attributes['label']) ? $attributes['label'] : '');

$iconName = $attributes['iconName'] ?? '';
$buttonSize = $attributes['size'] ?? 'md';
// Map button size to icon size (icons smaller than direct 1:1 mapping)
$iconSizeByButtonSize = ['xs' => '3xs', 'sm' => '2xs', 'md' => 'xs', 'lg' => 'xs', 'xl' => 'sm'];
$iconSize = $iconSizeByButtonSize[$buttonSize] ?? 'xs';

echo Blade::render('
    <div>
        <x-ui.button
            :element="$attributes->element ?? \'button\'"
            :theme-type="$attributes->themeType ?? \'solid\'"
            :theme-color="$attributes->themeColor ?? false"
            :size="$attributes->size ?? \'md\'"
            :arrow="$attributes->arrow ?? false"
            :pill="$attributes->pill ?? false"
            :type="$buttonType ?? false"
            :link="$link"
            :class="$attributes->className ?? \'\'"
        >
            @if($iconName)
                <x-slot name="icon">
                    <x-ui.icon :size="$iconSize">
                        @svg($iconName)
                    </x-ui.icon>
                </x-slot>
            @endif

            {!! $buttonLabel !!}
        </x-ui.button>
    </div>
    ',
    [
        'attributes' => (object) $attributes,
        'buttonType' => $buttonType,
        'link' => $attributes['link'] ?? [],
        'buttonLabel' => $buttonLabel,
        'iconName' => $iconName,
        'iconSize' => $iconSize,
    ]
);