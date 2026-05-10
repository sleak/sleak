<?php

use Illuminate\Support\Facades\Blade;

$linkLabel = !empty($content) ? $content : (!empty($attributes['label']) ? $attributes['label'] : '');

$arrow = $attributes['arrow'] ?? 'none';
if ($arrow === 'none' || $arrow === '') {
    $arrow = false;
}

$textAlign = $attributes['textAlign'] ?? false;
$alignClass = match ($textAlign) {
    'left' => 'text-left',
    'center' => 'text-center',
    'right' => 'text-right',
    default => '',
};

$wrapperParts = array_filter([
    trim($attributes['className'] ?? ''),
    $alignClass,
    $textAlign ? 'w-full' : '',
]);
$wrapperClass = trim(implode(' ', $wrapperParts));

echo Blade::render('
    <div class="{{ $wrapperClass }}">
        <x-ui.link
            :theme-color="$attributes->themeColor ?? false"
            :size="$attributes->size ?? \'md\'"
            :arrow="$arrow"
            :underline="$attributes->underline ?? true"
            :link="$link"
        >
            {!! $linkLabel !!}
        </x-ui.link>
    </div>
    ',
    [
        'attributes' => (object) $attributes,
        'link' => $attributes['link'] ?? [],
        'linkLabel' => $linkLabel,
        'arrow' => $arrow,
        'wrapperClass' => $wrapperClass,
    ]
);
