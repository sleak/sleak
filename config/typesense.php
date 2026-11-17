<?php

return [
    'enabled' => env('TYPESENSE_ENABLED', false),
    'default_language' => env('TYPESENSE_DEFAULT_LANGUAGE', 'sv'),
    'host' => env('TYPESENSE_HOST', 'localhost'),
    'port' => env('TYPESENSE_PORT', 8108),
    'api_key' => env('TYPESENSE_API_KEY', 'xyz'),
    'protocol' => env('TYPESENSE_PROTOCOL', 'http'),
    'batch_size' => env('TYPESENSE_BATCH_SIZE', 100),
    'timeout' => env('TYPESENSE_TIMEOUT', 30),
    'post_types' => ['post', 'page'],
];
