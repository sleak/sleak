<?php

use Illuminate\Support\Facades\Blade;

$attributes = is_array($attributes) ? $attributes : [];
$id = $attributes['id'] ?? '';
$label = $attributes['label'] ?? '';
if ($id === '' && $label !== '') {
    $id = sanitize_title($label);
}
if ($id === '') {
    $id = 'tab-item';
}

echo Blade::render('
    <x-organizers.tab-item
        :id="$id"
        :class="$attributes->className ?? \'\'"
    >
        {!! $content !!}
    </x-organizers.tab-item>
', [
    'id' => $id,
    'attributes' => (object) $attributes,
    'content' => $content,
]);
