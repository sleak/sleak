<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Justify
    |--------------------------------------------------------------------------
    |
    | Maps alignment names to justify utilities.
    |
    */

    'justify' => [
        'top' => 'justify-start',
        'start' => 'justify-start',
        'left' => 'justify-start',
        'center' => 'justify-center',
        'end' => 'justify-end',
        'bottom' => 'justify-end',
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
    | Vertical align
    |--------------------------------------------------------------------------
    |
    | Maps alignment names to items utilities for the cross axis.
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
    | Align
    |--------------------------------------------------------------------------
    |
    | Maps alignment names to items utilities.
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
    | Container size
    |--------------------------------------------------------------------------
    |
    | Maps container names to max-width utilities.
    |
    */

    'containerSize' => [
        'prose' => 'max-w-prose',
        'content' => 'max-w-content',
        'page' => 'max-w-page',
        'wide' => 'max-w-wide',
    ],

    /*
    |--------------------------------------------------------------------------
    | Text align
    |--------------------------------------------------------------------------
    |
    | Maps text alignment names to text utilities.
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

    /*
    |--------------------------------------------------------------------------
    | Min height
    |--------------------------------------------------------------------------
    |
    | Maps min-height values to min-h utilities.
    | responsive names the breakpoint key for each prop.
    |
    */

    'minHeight' => [
        'base' => [
            '300px' => 'min-h-[300px]',
            '400px' => 'min-h-[400px]',
            '500px' => 'min-h-[500px]',
            '600px' => 'min-h-[600px]',
            '700px' => 'min-h-[700px]',
            '50dvh' => 'min-h-[50dvh]',
            '75dvh' => 'min-h-[75dvh]',
        ],
        'sm' => [
            '300px' => 'sm:min-h-[300px]',
            '400px' => 'sm:min-h-[400px]',
            '500px' => 'sm:min-h-[500px]',
            '600px' => 'sm:min-h-[600px]',
            '700px' => 'sm:min-h-[700px]',
            '50dvh' => 'sm:min-h-[50dvh]',
            '75dvh' => 'sm:min-h-[75dvh]',
        ],
        'md' => [
            '300px' => 'md:min-h-[300px]',
            '400px' => 'md:min-h-[400px]',
            '500px' => 'md:min-h-[500px]',
            '600px' => 'md:min-h-[600px]',
            '700px' => 'md:min-h-[700px]',
            '50dvh' => 'md:min-h-[50dvh]',
            '75dvh' => 'md:min-h-[75dvh]',
        ],
        'lg' => [
            '300px' => 'lg:min-h-[300px]',
            '400px' => 'lg:min-h-[400px]',
            '500px' => 'lg:min-h-[500px]',
            '600px' => 'lg:min-h-[600px]',
            '700px' => 'lg:min-h-[700px]',
            '50dvh' => 'lg:min-h-[50dvh]',
            '75dvh' => 'lg:min-h-[75dvh]',
        ],
        'xl' => [
            '300px' => 'xl:min-h-[300px]',
            '400px' => 'xl:min-h-[400px]',
            '500px' => 'xl:min-h-[500px]',
            '600px' => 'xl:min-h-[600px]',
            '700px' => 'xl:min-h-[700px]',
            '50dvh' => 'xl:min-h-[50dvh]',
            '75dvh' => 'xl:min-h-[75dvh]',
        ],
        'responsive' => [
            'minHeightSm' => 'sm',
            'minHeightMd' => 'md',
            'minHeightLg' => 'lg',
            'minHeightXl' => 'xl',
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Decoration position
    |--------------------------------------------------------------------------
    |
    | Maps decoration position to top and bottom utilities.
    | responsive names the breakpoint key for each prop.
    |
    */

    'decorPosition' => [
        'base' => [
            'bottom' => 'bottom-0 top-auto',
            'top' => 'top-0 bottom-auto',
            'inline' => '',
        ],
        'sm' => [
            'bottom' => 'sm:bottom-0 sm:top-auto',
            'top' => 'sm:top-0 sm:bottom-auto',
            'inline' => '',
        ],
        'md' => [
            'bottom' => 'md:bottom-0 md:top-auto',
            'top' => 'md:top-0 md:bottom-auto',
            'inline' => '',
        ],
        'lg' => [
            'bottom' => 'lg:bottom-0 lg:top-auto',
            'top' => 'lg:top-0 lg:bottom-auto',
            'inline' => '',
        ],
        'xl' => [
            'bottom' => 'xl:bottom-0 xl:top-auto',
            'top' => 'xl:top-0 xl:bottom-auto',
            'inline' => '',
        ],
        'responsive' => [
            'positionSm' => 'sm',
            'positionMd' => 'md',
            'positionLg' => 'lg',
            'positionXl' => 'xl',
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Decoration absolute
    |--------------------------------------------------------------------------
    |
    | Maps absolute on and off to absolute and relative.
    | responsive names the breakpoint key for each prop.
    |
    */

    'decorAbsolute' => [
        'base' => [
            1 => 'absolute',
            0 => 'relative',
        ],
        'sm' => [
            1 => 'sm:absolute',
            0 => 'sm:relative',
        ],
        'md' => [
            1 => 'md:absolute',
            0 => 'md:relative',
        ],
        'lg' => [
            1 => 'lg:absolute',
            0 => 'lg:relative',
        ],
        'xl' => [
            1 => 'xl:absolute',
            0 => 'xl:relative',
        ],
        'responsive' => [
            'absoluteSm' => 'sm',
            'absoluteMd' => 'md',
            'absoluteLg' => 'lg',
            'absoluteXl' => 'xl',
        ],
    ],

];
