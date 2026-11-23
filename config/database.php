<?php

return [
    /*
    |--------------------------------------------------------------------------
    | WordPress connection
    |--------------------------------------------------------------------------
    |
    | The wordpress connection is the Eloquent lane. It must use the same
    | database and table prefix as WordPress. Facade models in app/PostTypes
    | do not use this connection. Eloquent models in app/Models do. There is
    | no migrations path. Schema changes belong to WordPress.
    |
    */

    'default' => env('DB_CONNECTION', 'wordpress'),

    'connections' => [
        'wordpress' => [
            'driver' => 'mysql',
            'host' => env('DB_HOST') ?? (defined('DB_HOST') ? DB_HOST : '127.0.0.1'),
            'database' => env('DB_NAME') ?? (defined('DB_NAME') ? DB_NAME : ''),
            'username' => env('DB_USER') ?? (defined('DB_USER') ? DB_USER : ''),
            'password' => env('DB_PASSWORD') ?? (defined('DB_PASSWORD') ? DB_PASSWORD : ''),
            'charset' => 'utf8mb4',
            'collation' => 'utf8mb4_general_ci',
            'prefix' => env('DB_PREFIX') ?? (defined('DB_PREFIX') ? DB_PREFIX : 'wp_'),
            'strict' => true,
            'engine' => null,
        ],
    ],
];
