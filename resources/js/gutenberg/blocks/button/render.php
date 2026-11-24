<?php

use Illuminate\Support\Facades\Blade;

$type = $attributes['type'] ?? 'button';
$buttonLabel = !empty($content) ? $content : ($attributes['label'] ?? '');

$iconName = $attributes['iconName'] ?? '';
$buttonSize = $attributes['size'] ?? 'md';
// Map button size to icon size (icons smaller than direct 1:1 mapping)
$iconSizeByButtonSize = ['xs' => '3xs', 'sm' => '2xs', 'md' => 'xs', 'lg' => 'xs', 'xl' => 'sm'];
$iconSize = $iconSizeByButtonSize[$buttonSize] ?? 'xs';

echo Blade::render('
    <div>
        <x-ui.button
            :element="$attributes->element ?? \'button\'"
            :variant="$attributes->variant ?? \'solid\'"
            :color="$attributes->color ?? \'neutral\'"
            :size="$attributes->size ?? \'md\'"
            :arrow="$attributes->arrow ?? false"
            :pill="$attributes->pill ?? false"
            :type="$type"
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
        'type' => $type,
        'link' => $attributes['link'] ?? [],
        'buttonLabel' => $buttonLabel,
        'iconName' => $iconName,
        'iconSize' => $iconSize,
    ]
);