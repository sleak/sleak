<?php

return [
    'paths' => [
        'post_types' => app_path('PostTypes'),
        'taxonomies' => app_path('Taxonomies'),
    ],
    'builtins' => [
        'post' => App\PostTypes\Post::class,
        'page' => App\PostTypes\Page::class,
        'attachment' => App\PostTypes\Attachment::class,
        'category' => App\Taxonomies\Category::class,
        'post_tag' => App\Taxonomies\Tag::class,
    ],
    'cache' => true,
    'text_domain' => 'sleak',
];
