<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Common Vertical Spacing Classes (Laravel)
    |--------------------------------------------------------------------------
    |
    | Maps vertical spacing values to Tailwind space-y-* classes.
    | Used in Laravel components.
    |
    */

    'verticalSpacing' => [
        0 => 'space-y-0',
        1 => 'space-y-1',
        2 => 'space-y-2',
        3 => 'space-y-3',
        4 => 'space-y-4',
        5 => 'space-y-5',
        6 => 'space-y-6',
        7 => 'space-y-7',
        8 => 'space-y-8',
        9 => 'space-y-9',
        10 => 'space-y-10',
        11 => 'space-y-11',
        12 => 'space-y-12',
    ],

    /*
    |--------------------------------------------------------------------------
    | Common Vertical Spacing Classes (Blocks - Nested)
    |--------------------------------------------------------------------------
    |
    | Maps vertical spacing values to Tailwind space-nested-y-* classes.
    | Used in Gutenberg block editor for nested content.
    |
    */

    'verticalSpacingNested' => [
        0 => 'space-nested-y-0',
        1 => 'space-nested-y-1',
        2 => 'space-nested-y-2',
        3 => 'space-nested-y-3',
        4 => 'space-nested-y-4',
        5 => 'space-nested-y-5',
        6 => 'space-nested-y-6',
        7 => 'space-nested-y-7',
        8 => 'space-nested-y-8',
        9 => 'space-nested-y-9',
        10 => 'space-nested-y-10',
        11 => 'space-nested-y-11',
        12 => 'space-nested-y-12',
    ],

    /*
    |--------------------------------------------------------------------------
    | Common Justify Content Classes
    |--------------------------------------------------------------------------
    |
    | Maps justify values to Tailwind justify-* classes.
    |
    */

    'justify' => [
        'start' => 'justify-start',
        'left' => 'justify-start',
        'center' => 'justify-center',
        'end' => 'justify-end',
        'right' => 'justify-end',
        'between' => 'justify-between',
        'space-between' => 'justify-between',
        'around' => 'justify-around',
        'space-around' => 'justify-around',
        'evenly' => 'justify-evenly',
        'space-evenly' => 'justify-evenly',
    ],

    /*
    |--------------------------------------------------------------------------
    | Common Vertical Align Classes
    |--------------------------------------------------------------------------
    |
    | Maps vertical align values to Tailwind items-* classes.
    | Also available as 'align' for backward compatibility with grid components.
    |
    */

    'verticalAlign' => [
        'start' => 'items-start',
        'top' => 'items-start',
        'left' => 'items-start',
        'center' => 'items-center',
        'end' => 'items-end',
        'right' => 'items-end',
        'bottom' => 'items-end',
        'stretch' => 'items-stretch',
        'baseline' => 'items-baseline',
    ],

    /*
    |--------------------------------------------------------------------------
    | Common Align Classes (Alias for verticalAlign)
    |--------------------------------------------------------------------------
    |
    | Alias for verticalAlign used by grid components.
    | Maps align values to Tailwind items-* classes.
    |
    */

    'align' => [
        'start' => 'items-start',
        'center' => 'items-center',
        'end' => 'items-end',
        'stretch' => 'items-stretch',
        'baseline' => 'items-baseline',
    ],

    /*
    |--------------------------------------------------------------------------
    | Common Container Size Classes
    |--------------------------------------------------------------------------
    |
    | Maps container size values to Tailwind max-width classes.
    |
    */

    'containerSize' => [
        'xs' => 'max-w-xs',
        'sm' => 'max-w-sm',
        'md' => 'max-w-md',
        'lg' => 'max-w-lg',
        'xl' => 'max-w-xl',
        '2xl' => 'max-w-2xl',
        '3xl' => 'max-w-3xl',
        '4xl' => 'max-w-4xl',
        '5xl' => 'max-w-5xl',
        '6xl' => 'max-w-6xl',
        '7xl' => 'max-w-7xl',
        '8xl' => 'max-w-8xl',
    ],

    /*
    |--------------------------------------------------------------------------
    | Common Text Align Classes
    |--------------------------------------------------------------------------
    |
    | Maps text align values to Tailwind text-* classes.
    |
    */

    'textAlign' => [
        'left' => 'text-left',
        'center' => 'text-center',
        'right' => 'text-right',
        'justify' => 'text-justify',
        'start' => 'text-start',
        'end' => 'text-end',
    ],
];

