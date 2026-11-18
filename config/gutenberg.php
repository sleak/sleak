<?php

/*
| Gutenberg block allowlist.
|
| `allowed` replaces the editor inserter list. Set it to null to leave
| WordPress's own list untouched. Sites can still change the list with
| the `sleak/gutenberg/allowed` filter.
*/

return [
    'blocks_path' => resource_path('js/gutenberg/blocks'),
    'filters_path' => app_path('Blocks/Filters'),
    'category' => [
        'slug' => 'sleak',
        'title' => 'sleak',
    ],
    'allowed' => [
        'core/block',
        'core/image',
        'core/paragraph',
        'core/heading',
        'core/quote',
        'core/list',
        'core/list-item',
        'core/embed',
        'core/video',
        'core/gallery',
        'core/table',
        'core/html',
        'core/separator',
        'core/spacer',
        'sleak/alert',
        'sleak/button',
        'sleak/link',
        'sleak/buttons',
        'sleak/icon',
        'sleak/stack',
        'sleak/row',
        'sleak/section',
        'sleak/grid',
        'sleak/grid-column',
        'sleak/container',
        'sleak/half-container',
        'sleak/accordion',
        'sleak/accordion-item',
        'sleak/tabs',
        'sleak/tab-item',
        'sleak/plain-card',
        'sleak/media',
        'sleak/image-card',
        'sleak/card',
        'acf/video',
        'acf/posts',
        'acf/image-gallery',
    ],
    'text_domain' => 'sleak',
    'editor' => [
        'style' => 'resources/css/editor.css',
        'overrides' => 'resources/css/editor-overrides.scss',
        'script' => 'resources/js/editor.js',
        'iframe_script' => 'resources/js/editor-iframe.js',
        'deps' => 'editor.deps.json',
        'handle' => 'editor-js',
        'dependencies' => ['wp-i18n', 'parity'],
        'translations' => resource_path('lang'),
    ],
];
