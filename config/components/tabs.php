<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Tabs Base Classes
    |--------------------------------------------------------------------------
    |
    | Base classes applied to tabs navigation wrapper.
    |
    */

    'base' => 'flex items-center gap-6 py-3 overflow-x-auto',

    /*
    |--------------------------------------------------------------------------
    | Tabs Active Item Classes
    |--------------------------------------------------------------------------
    |
    | Base classes applied to active tab buttons.
    |
    */

    'active' => [
        'base' => 'inline-flex shrink-0 items-center gap-2 px-5 py-3 rounded font-medium transition-colors duration-150 text-black cursor-pointer focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-offset-0',
        'default' => 'bg-gray-100',
    ],

    /*
    |--------------------------------------------------------------------------
    | Tabs Inactive Item Classes
    |--------------------------------------------------------------------------
    |
    | Classes applied to inactive tab buttons.
    |
    */

    'inactive' => [
        'base' => 'inline-flex shrink-0 items-center gap-2 font-medium text-gray-900 cursor-pointer underline underline-offset-3 hover:text-gray-950 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-gray-500 focus-visible:ring-offset-0 py-3 rounded transition-colors duration-150',
    ],

    /*
    |--------------------------------------------------------------------------
    | Tabs Theme Color Classes
    |--------------------------------------------------------------------------
    |
    | Background color classes for active tab based on theme color.
    |
    */

    'themeColors' => [
        'primary' => 'bg-primary-100 focus-visible:ring-primary-500',
        'secondary' => 'bg-secondary-100 focus-visible:ring-secondary-500',
        'success' => 'bg-green-100 focus-visible:ring-green-500',
        'warning' => 'bg-orange-100 focus-visible:ring-orange-500',
        'danger' => 'bg-red-100 focus-visible:ring-red-500',
        'gray' => 'bg-gray-100 focus-visible:ring-gray-500',
    ],
];
