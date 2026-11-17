<?php

/*
| Gutenberg block allowlist.
|
| `allowed` replaces the editor inserter list. Set it to null to leave
| WordPress's own list untouched. Sites can still change the list with
| the `sleak/blocks/allowed` filter, which receives the configured array
| and the block editor context.
*/

return [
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
];
