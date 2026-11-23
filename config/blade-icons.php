<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Icon sets
    |--------------------------------------------------------------------------
    |
    | Default icon sets. The key is the set name.
    |
    */

    'sets' => [
        'default' => [
            /*
            |--------------------------------------------------------------------------
            | Icons path
            |--------------------------------------------------------------------------
            |
            | Relative path from the app root to the SVG directory. Icons are
            | loaded recursively. Relative to the disk root when disk is set.
            |
            */

            'path' => 'resources/svg',

            /*
            |--------------------------------------------------------------------------
            | Filesystem disk
            |--------------------------------------------------------------------------
            |
            | Optional filesystem disk to read icons from. When set, path
            | starts from the disk root.
            |
            */

            'disk' => '',

            /*
            |--------------------------------------------------------------------------
            | Default prefix
            |--------------------------------------------------------------------------
            |
            | Prefix for icon names in this set. The dash separator is applied
            | automatically. It is required and must be unique.
            |
            */

            'prefix' => 'icon',

            /*
            |--------------------------------------------------------------------------
            | Fallback icon
            |--------------------------------------------------------------------------
            |
            | Icon used when an icon in this set cannot be found.
            |
            */

            'fallback' => '',

            /*
            |--------------------------------------------------------------------------
            | Default set classes
            |--------------------------------------------------------------------------
            |
            | Classes applied to every icon in this set.
            |
            */

            'class' => '',

            /*
            |--------------------------------------------------------------------------
            | Default set attributes
            |--------------------------------------------------------------------------
            |
            | Attributes applied to every icon in this set.
            |
            */

            'attributes' => [
                // 'width' => 50,
                // 'height' => 50,
            ],
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Global default classes
    |--------------------------------------------------------------------------
    |
    | Classes applied to every icon.
    |
    */

    'class' => '',

    /*
    |--------------------------------------------------------------------------
    | Global default attributes
    |--------------------------------------------------------------------------
    |
    | Attributes applied to every icon.
    |
    */

    'attributes' => [
        // 'width' => 50,
        // 'height' => 50,
    ],

    /*
    |--------------------------------------------------------------------------
    | Global fallback icon
    |--------------------------------------------------------------------------
    |
    | Icon used when an icon in any set cannot be found. It can reference
    | any icon from any configured set.
    |
    */

    'fallback' => '',

    /*
    |--------------------------------------------------------------------------
    | Components
    |--------------------------------------------------------------------------
    |
    | Settings for the Blade icon component.
    |
    */

    'components' => [
        /*
        |--------------------------------------------------------------------------
        | Disable components
        |--------------------------------------------------------------------------
        |
        | Disables Blade components completely. Useful when a large icon
        | library makes component discovery slow.
        |
        */

        'disabled' => false,

        /*
        |--------------------------------------------------------------------------
        | Default icon component name
        |--------------------------------------------------------------------------
        |
        | Name of the default Icon class component.
        |
        */

        'default' => 'icon',
    ],
];
