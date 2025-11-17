<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Button Base Classes
    |--------------------------------------------------------------------------
    |
    | Base classes applied to all buttons.
    |
    */

    'base' => 'inline-flex items-center justify-center gap-x-1 cursor-pointer font-semibold transition-colors duration-200 focus-visible:outline-2 focus-visible:outline-offset-2 no-underline contrast-more:ring-1 contrast-more:ring-black',

    /*
    |--------------------------------------------------------------------------
    | Button Theme Color Classes
    |--------------------------------------------------------------------------
    |
    | Maps theme color and type combinations to Tailwind classes.
    | First level key is themeColor, second level is themeType (solid/outline).
    |
    */

    'themeColor' => [
        'primary' => [
            'solid' => 'bg-primary-500 text-white dark:text-black hover:bg-primary-600 focus-visible:outline-primary-600',
            'outline' => 'border border-primary-500 text-primary-600 hover:bg-primary-50 focus-visible:outline-primary-600',
        ],
        'secondary' => [
            'solid' => 'bg-secondary-500 text-white dark:text-black hover:bg-secondary-600 focus-visible:outline-secondary-600',
            'outline' => 'border border-secondary-300 text-secondary-700 hover:bg-secondary-50 focus-visible:outline-secondary-600',
        ],
        'success' => [
            'solid' => 'bg-green-500 text-white dark:text-black hover:bg-green-600 focus-visible:outline-green-600',
            'outline' => 'border border-green-500 text-green-600 hover:bg-green-50 focus-visible:outline-green-600',
        ],
        'danger' => [
            'solid' => 'bg-red-500 text-white dark:text-black hover:bg-red-500 focus-visible:outline-red-600',
            'outline' => 'border border-red-500 text-red-600 hover:bg-red-50 focus-visible:outline-red-600',
        ],
        'warning' => [
            'solid' => 'bg-yellow-500 text-white dark:text-black hover:bg-yellow-600 focus-visible:outline-yellow-600',
            'outline' => 'border border-yellow-500 text-yellow-600 hover:bg-yellow-50 focus-visible:outline-yellow-600',
        ],
        'default' => [
            'solid' => 'bg-gray-900 text-white dark:text-black hover:bg-gray-700 focus-visible:outline-gray-600',
            'outline' => 'border border-gray-800 text-gray-800 hover:bg-gray-100/50 dark:hover:bg-gray-900/20 focus-visible:outline-gray-600',
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Button Pill Classes
    |--------------------------------------------------------------------------
    |
    | Maps pill boolean to border radius classes.
    |
    */

    'pill' => [
        'true' => 'rounded-full',
        'false' => 'rounded-lg',
    ],

    /*
    |--------------------------------------------------------------------------
    | Button Size Classes
    |--------------------------------------------------------------------------
    |
    | Maps size values to Tailwind padding and text size classes.
    |
    */

    'size' => [
        'xs' => 'px-3 py-1.5 text-xs',
        'sm' => 'px-4 py-2.5 text-sm',
        'md' => 'px-6 py-3 text-sm',
        'lg' => 'px-7 py-3.5 text-base',
        'xl' => 'px-9 py-4 text-lg',
    ],

    /*
    |--------------------------------------------------------------------------
    | Button Chevron Classes
    |--------------------------------------------------------------------------
    |
    | Gap class applied when chevron is enabled.
    |
    */

    'chevron' => 'gap-x-1',
];

