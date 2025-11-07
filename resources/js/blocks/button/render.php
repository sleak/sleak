<?php

use Illuminate\Support\Facades\Blade;

// Map buttonType to type if type is not set
$buttonType = !empty($attributes['type']) ? $attributes['type'] : (!empty($attributes['buttonType']) ? $attributes['buttonType'] : null);

// Prepare link array
$link = [];
if (!empty($attributes['link'])) {
    $linkData = is_array($attributes['link']) ? $attributes['link'] : (array) $attributes['link'];
    $link = [
        'href' => $linkData['href'] ?? false,
        'title' => $linkData['title'] ?? false,
        'target' => $linkData['target'] ?? false,
        'rel' => $linkData['rel'] ?? false,
        'download' => $linkData['download'] ?? false,
    ];
}

// Get label - use content if available (from saved HTML), otherwise use label attribute
$buttonLabel = !empty($content) ? $content : (!empty($attributes['label']) ? $attributes['label'] : '');

$chevron = $attributes['chevron'] ?? false;

$hasChevronDir = array_key_exists('chevronDir', $attributes);
$chevronDir = $hasChevronDir ? strtolower((string) $attributes['chevronDir']) : null;

if ($hasChevronDir && $chevronDir !== '') {
    if ($chevron === false) {
        $chevron = $chevronDir === 'right' ? false : $chevronDir;
    } else {
        $chevron = $chevronDir;
    }
}

echo Blade::render('
    <x-ui.button
        :element="$attributes->element ?? \'button\'"
        :theme-type="$attributes->themeType ?? \'solid\'"
        :theme-color="$attributes->themeColor ?? false"
        :size="$attributes->size ?? \'md\'"
        :chevron="$chevron"
        :pill="$attributes->pill ?? false"
        :type="$buttonType ?? false"
        :link="$link"
        :class="$attributes->className ?? \'\'"
    >
        {!! $buttonLabel !!}
    </x-ui.button>
    ', 
    [
        'attributes' => (object) $attributes,
        'buttonType' => $buttonType,
        'link' => $link,
        'buttonLabel' => $buttonLabel,
        'chevron' => $chevron,
    ]
);

