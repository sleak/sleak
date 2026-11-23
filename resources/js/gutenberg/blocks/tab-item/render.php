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

$activeId = '';

if (isset($block) && is_object($block)) {
    $activeId = (string) ($block->context['sleak/activeTabId'] ?? '');
}

$active = $activeId === '' || $activeId === $id;

echo Blade::render('
    <x-organizers.tab-item
        :id="$id"
        :active="$active"
        :class="$attributes->className ?? \'\'"
    >
        {!! $content !!}
    </x-organizers.tab-item>
', [
    'id' => $id,
    'active' => $active,
    'attributes' => (object) $attributes,
    'content' => $content,
]);
