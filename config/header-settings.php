<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Header settings
    |--------------------------------------------------------------------------
    |
    | Defaults for the header, keyed by home, taxonomies, and archives.
    | Each entry sets type, theme, and color.
    |
    */

    'home' => [
        'type' => 'solid',
        'theme' => 'default',
        'color' => 'none',
    ],

    'taxonomies' => [
        'categories' => [
            'type' => 'solid',
            'theme' => 'default',
            'color' => 'none',
        ],
    ],

    'archives' => [
        'event' => [
            'type' => 'transparent',
            'theme' => 'default',
            'color' => 'none',
        ],
    ],
];
