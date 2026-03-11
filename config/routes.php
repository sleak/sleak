<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Route Configuration
    |--------------------------------------------------------------------------
    |
    | Maps route names between languages for custom routes and includes
    | SEO metadata (title, description, meta tags) for each route.
    |
    | Structure:
    | [
    |     'route-group' => [
    |         'sv' => 'route.name.sv',
    |         'en' => 'route.name.en',
    |         'seo' => [
    |             'sv' => ['title' => '...', 'description' => '...', 'meta' => [...]],
    |             'en' => ['title' => '...', 'description' => '...', 'meta' => [...]]
    |         ]
    |     ]
    | ]
    |
    */

    'search' => [
        'sv' => 'search.sv',
        'seo' => [
            'sv' => [
                'title' => 'Sök',
                'description' => 'Sök efter innehåll på webbplatsen',
                'meta' => [
                    'robots' => 'noindex follow',
                ],
            ],
        ],
    ],

    'styleguide' => [
        'sv' => 'styleguide',
        'seo' => [
            'sv' => [
                'title' => 'Stilguide',
                'description' => 'Stilguide för webbplatsen',
            ],
        ],
    ],
];
