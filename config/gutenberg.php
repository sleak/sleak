<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Block and filter paths
    |--------------------------------------------------------------------------
    |
    | Where native blocks and render filters are discovered.
    |
    */

    'blocks_path' => resource_path('js/gutenberg/blocks'),
    'filters_path' => app_path('Editor/Filters'),

    /*
    |--------------------------------------------------------------------------
    | Block category
    |--------------------------------------------------------------------------
    |
    | Category added to the editor inserter.
    |
    */

    'category' => [
        'slug' => 'sleak',
        'title' => 'sleak',
    ],

    /*
    |--------------------------------------------------------------------------
    | Allowed blocks
    |--------------------------------------------------------------------------
    |
    | Replaces the editor inserter list. Set it to null to leave WordPress's
    | own list untouched. Sites can still change the list with the
    | sleak/gutenberg/allowed filter.
    |
    */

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

    /*
    |--------------------------------------------------------------------------
    | Text domain
    |--------------------------------------------------------------------------
    |
    | Text domain used for block translations.
    |
    */

    'text_domain' => 'sleak',

    /*
    |--------------------------------------------------------------------------
    | Editor assets
    |--------------------------------------------------------------------------
    |
    | Styles, scripts, and translations loaded with the block editor.
    |
    */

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
