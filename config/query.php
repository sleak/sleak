<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Paths
    |--------------------------------------------------------------------------
    |
    | Discovery roots for post types and taxonomies.
    |
    */

    'paths' => [
        'post_types' => app_path('PostTypes'),
        'taxonomies' => app_path('Taxonomies'),
    ],

    /*
    |--------------------------------------------------------------------------
    | Built-in types
    |--------------------------------------------------------------------------
    |
    | WordPress types that are not discovered from the paths above.
    |
    */

    'builtins' => [
        'post' => App\PostTypes\Post::class,
        'page' => App\PostTypes\Page::class,
        'attachment' => App\PostTypes\Attachment::class,
        'category' => App\Taxonomies\Category::class,
        'post_tag' => App\Taxonomies\Tag::class,
    ],

    /*
    |--------------------------------------------------------------------------
    | Cache
    |--------------------------------------------------------------------------
    |
    | Cache the discovered registration classes.
    |
    */

    'cache' => true,

    /*
    |--------------------------------------------------------------------------
    | Text domain
    |--------------------------------------------------------------------------
    |
    | Text domain used when registration labels are translated.
    |
    */

    'text_domain' => 'sleak',
];
