<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Route meta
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
        'en' => 'search',
        'sv' => 'search.sv',
        'seo' => [
            'en' => [
                'title' => 'Search',
                'description' => 'Search the site',
                'meta' => [
                    'robots' => 'noindex follow',
                ],
            ],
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
        'en' => 'styleguide',
        'sv' => 'styleguide',
        'seo' => [
            'en' => [
                'title' => 'Style guide',
                'description' => 'Style guide for the site',
            ],
            'sv' => [
                'title' => 'Stilguide',
                'description' => 'Stilguide för webbplatsen',
            ],
        ],
    ],
];
