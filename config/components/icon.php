<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Icon Base Classes
    |--------------------------------------------------------------------------
    |
    | Base classes applied to all icons.
    |
    */

    'base' => 'inline-flex items-center justify-center relative',

    /*
    |--------------------------------------------------------------------------
    | Icon Size Classes
    |--------------------------------------------------------------------------
    |
    | Maps size values to Tailwind size classes.
    |
    */

    'size' => [
        '2xs' => 'size-4',
        'xs' => 'size-5',
        'sm' => 'size-6',
        'md' => 'size-8',
        'lg' => 'size-10',
        'xl' => 'size-14',
    ],

    /*
    |--------------------------------------------------------------------------
    | Icon Type Classes
    |--------------------------------------------------------------------------
    |
    | Maps type values to padding classes (only applies when type is 'boxed').
    |
    */

    'type' => [
        'boxed' => [
            'xs' => 'p-2',
            'sm' => 'p-2.5',
            'md' => 'p-3',
            'lg' => 'p-4',
            'xl' => 'p-7',
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Icon Inner Div Classes
    |--------------------------------------------------------------------------
    |
    | Maps type to inner div classes.
    |
    */

    'innerDiv' => [
        'boxed' => 'flex items-center justify-center [&>svg]:w-full [&>svg]:h-full',
        'default' => 'w-full h-full flex items-center justify-center [&>svg]:w-full [&>svg]:h-full',
    ],

    /*
    |--------------------------------------------------------------------------
    | Icon Pill Classes
    |--------------------------------------------------------------------------
    |
    | Maps pill boolean to border radius classes (only applies when boxed).
    |
    */

    'pill' => [
        'true' => 'rounded-full',
        'false' => 'rounded-lg',
    ],

    /*
    |--------------------------------------------------------------------------
    | Icon Theme Color Classes
    |--------------------------------------------------------------------------
    |
    | Maps theme color values to Tailwind classes (only applies when boxed).
    |
    */

    'theme' => [
        'primary' => 'bg-primary-50 text-primary-500 fill-primary-500 contrast-more:ring-1 contrast-more:ring-black',
        'secondary' => 'bg-secondary-50 text-secondary-500 fill-secondary-500 contrast-more:ring-1 contrast-more:ring-black',
        'success' => 'bg-green-50 text-green-500 fill-green-500 contrast-more:ring-1 contrast-more:ring-black',
        'warning' => 'bg-orange-50 text-orange-500 fill-orange-500 contrast-more:ring-1 contrast-more:ring-black',
        'danger' => 'bg-red-50 text-red-500 fill-red-500 contrast-more:ring-1 contrast-more:ring-black',
        'default' => 'bg-gray-100 text-gray-700 fill-gray-700 contrast-more:ring-1 contrast-more:ring-black',
    ],

    /*
    |--------------------------------------------------------------------------
    | Icon Default Color Classes
    |--------------------------------------------------------------------------
    |
    | Default color classes when not boxed.
    |
    */

    'defaultColor' => 'text-current fill-current',

    /*
    |--------------------------------------------------------------------------
    | Icon Cursor Classes
    |--------------------------------------------------------------------------
    |
    | Maps cursor values to Tailwind cursor classes.
    |
    */

    'cursor' => [
        'pointer' => 'cursor-pointer',
        'not-allowed' => 'cursor-not-allowed',
        'wait' => 'cursor-wait',
        'grab' => 'cursor-grab',
        'grabbing' => 'cursor-grabbing',
    ],

    /*
    |--------------------------------------------------------------------------
    | Icon Rotation Classes
    |--------------------------------------------------------------------------
    |
    | Maps rotation values to Tailwind rotation classes.
    |
    */

    'rotate' => [
        '0' => 'rotate-0',
        '90' => 'rotate-90',
        '180' => 'rotate-180',
        '270' => 'rotate-[270deg]',
        '360' => 'rotate-360',
    ],

    /*
    |--------------------------------------------------------------------------
    | Icon Interactive Classes
    |--------------------------------------------------------------------------
    |
    | Classes applied when element is button or link.
    |
    */

    'interactive' => [
        'base' => 'transition-transform duration-200 hover:scale-110 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-offset-2',
        'cursor' => 'cursor-pointer',
    ],

    /*
    |--------------------------------------------------------------------------
    | Icon Focus Ring Classes
    |--------------------------------------------------------------------------
    |
    | Maps theme to focus ring colors (only applies when interactive).
    |
    */

    'focusRing' => [
        'primary' => 'focus-visible:ring-primary-500',
        'secondary' => 'focus-visible:ring-secondary-500',
        'success' => 'focus-visible:ring-green-500',
        'warning' => 'focus-visible:ring-yellow-500',
        'danger' => 'focus-visible:ring-red-500',
        'default' => 'focus-visible:ring-gray-500',
    ],
];

