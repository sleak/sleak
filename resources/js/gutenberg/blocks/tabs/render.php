<?php

use Illuminate\Support\Facades\Blade;

$attributes = is_array($attributes) ? $attributes : [];
$tabs = $attributes['_tabsArray'] ?? [];

if (empty($tabs) && isset($block) && ! empty($block->parsed_block['innerBlocks'] ?? [])) {
    $index = 0;
    foreach ($block->parsed_block['innerBlocks'] as $inner) {
        if (($inner['blockName'] ?? '') === 'sleak/tab-item') {
            $attrs = $inner['attrs'] ?? [];
            $id = $attrs['id'] ?? '';
            $label = $attrs['label'] ?? '';
            $index++;
            $resolvedId = $id ?: ($label ? sanitize_title($label) : 'tab-' . $index);
            $resolvedLabel = $label ?: ($id ?: sprintf(__('Tab %d', 'sleak'), $index));
            $tabs[] = [
                'id' => $resolvedId,
                'label' => $resolvedLabel,
            ];
        }
    }
}

echo Blade::render('
    <x-organizers.tabs
        :tabs="$tabs"
        :default-tab="$defaultTab"
        :theme-color="$themeColor"
        :track="$track"
        :class="$className"
    >
        {!! $content !!}
    </x-organizers.tabs>
', [
    'tabs' => $tabs,
    'defaultTab' => $attributes['defaultTab'] ?? null,
    'themeColor' => $attributes['themeColor'] ?? 'primary',
    'track' => $attributes['track'] ?? 'subtle',
    'className' => $attributes['className'] ?? '',
    'content' => $content,
]);
