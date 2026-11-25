<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Typesense
    |--------------------------------------------------------------------------
    |
    | Search uses this connection only when enabled is true. Otherwise it
    | falls back to PostQuery.
    |
    */

    'enabled' => env('TYPESENSE_ENABLED', false),
    'default_language' => env('TYPESENSE_DEFAULT_LANGUAGE'),
    'host' => env('TYPESENSE_HOST', 'localhost'),
    'port' => env('TYPESENSE_PORT', 8108),
    'api_key' => env('TYPESENSE_API_KEY', ''),
    'protocol' => env('TYPESENSE_PROTOCOL', 'http'),
    'batch_size' => env('TYPESENSE_BATCH_SIZE', 100),
    'timeout' => env('TYPESENSE_TIMEOUT', 30),
    'search_timeout' => env('TYPESENSE_SEARCH_TIMEOUT', 2),
    'post_types' => ['post', 'page'],
];
