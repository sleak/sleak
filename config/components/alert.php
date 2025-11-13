<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Alert Base Classes
    |--------------------------------------------------------------------------
    |
    | Base classes applied to all alerts.
    |
    */

    'base' => 'rounded-lg border p-4 contrast-more:ring-1 contrast-more:ring-black',

    /*
    |--------------------------------------------------------------------------
    | Alert Theme Color Classes
    |--------------------------------------------------------------------------
    |
    | Maps theme color (type) values to Tailwind background and border classes.
    |
    */

    'themeColor' => [
        'info' => 'bg-blue-50 border-blue-200',
        'success' => 'bg-green-50 border-green-200',
        'warning' => 'bg-orange-50 border-orange-200',
        'error' => 'bg-red-50 border-red-200',
    ],

    /*
    |--------------------------------------------------------------------------
    | Alert Vertical Spacing Nested (for blocks)
    |--------------------------------------------------------------------------
    |
    | Vertical spacing for nested content in block editor.
    | Default is space-nested-y-3.
    |
    */

    'verticalSpacingNested' => 'space-nested-y-3',
];

