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
        '9xl' => 'max-w-9xl',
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

    /*
    |--------------------------------------------------------------------------
    | Common Min Height Classes
    |--------------------------------------------------------------------------
    |
    | Maps min height values to Tailwind min-height classes.
    | Used when full height is disabled.
    | All breakpoints are nested under the main 'minHeight' key.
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
    | Common Grid Column Classes
    |--------------------------------------------------------------------------
    |
    | Maps column count values to Tailwind grid-cols-* classes.
    | All breakpoints are nested under the main 'cols' key.
    |
    */

    'cols' => [
        'base' => [
            1 => 'grid-cols-1',
            2 => 'grid-cols-2',
            3 => 'grid-cols-3',
            4 => 'grid-cols-4',
            5 => 'grid-cols-5',
            6 => 'grid-cols-6',
            7 => 'grid-cols-7',
            8 => 'grid-cols-8',
            9 => 'grid-cols-9',
            10 => 'grid-cols-10',
            11 => 'grid-cols-11',
            12 => 'grid-cols-12',
        ],
        'sm' => [
            1 => 'sm:grid-cols-1',
            2 => 'sm:grid-cols-2',
            3 => 'sm:grid-cols-3',
            4 => 'sm:grid-cols-4',
            5 => 'sm:grid-cols-5',
            6 => 'sm:grid-cols-6',
            7 => 'sm:grid-cols-7',
            8 => 'sm:grid-cols-8',
            9 => 'sm:grid-cols-9',
            10 => 'sm:grid-cols-10',
            11 => 'sm:grid-cols-11',
            12 => 'sm:grid-cols-12',
        ],
        'md' => [
            1 => 'md:grid-cols-1',
            2 => 'md:grid-cols-2',
            3 => 'md:grid-cols-3',
            4 => 'md:grid-cols-4',
            5 => 'md:grid-cols-5',
            6 => 'md:grid-cols-6',
            7 => 'md:grid-cols-7',
            8 => 'md:grid-cols-8',
            9 => 'md:grid-cols-9',
            10 => 'md:grid-cols-10',
            11 => 'md:grid-cols-11',
            12 => 'md:grid-cols-12',
        ],
        'lg' => [
            1 => 'lg:grid-cols-1',
            2 => 'lg:grid-cols-2',
            3 => 'lg:grid-cols-3',
            4 => 'lg:grid-cols-4',
            5 => 'lg:grid-cols-5',
            6 => 'lg:grid-cols-6',
            7 => 'lg:grid-cols-7',
            8 => 'lg:grid-cols-8',
            9 => 'lg:grid-cols-9',
            10 => 'lg:grid-cols-10',
            11 => 'lg:grid-cols-11',
            12 => 'lg:grid-cols-12',
        ],
        'xl' => [
            1 => 'xl:grid-cols-1',
            2 => 'xl:grid-cols-2',
            3 => 'xl:grid-cols-3',
            4 => 'xl:grid-cols-4',
            5 => 'xl:grid-cols-5',
            6 => 'xl:grid-cols-6',
            7 => 'xl:grid-cols-7',
            8 => 'xl:grid-cols-8',
            9 => 'xl:grid-cols-9',
            10 => 'xl:grid-cols-10',
            11 => 'xl:grid-cols-11',
            12 => 'xl:grid-cols-12',
        ],
        'responsive' => [
            'colsSm' => 'sm',
            'colsMd' => 'md',
            'colsLg' => 'lg',
            'colsXl' => 'xl',
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Common Grid Gap Classes
    |--------------------------------------------------------------------------
    |
    | Maps gap values to Tailwind gap-* classes.
    | All breakpoints are nested under the main 'gap' key.
    |
    */

    'gap' => [
        'base' => [
            0 => 'gap-0',
            1 => 'gap-1',
            2 => 'gap-2',
            3 => 'gap-3',
            4 => 'gap-4',
            5 => 'gap-5',
            6 => 'gap-6',
            7 => 'gap-7',
            8 => 'gap-8',
            9 => 'gap-9',
            10 => 'gap-10',
            11 => 'gap-11',
            12 => 'gap-12',
        ],
        'sm' => [
            0 => 'sm:gap-0',
            1 => 'sm:gap-1',
            2 => 'sm:gap-2',
            3 => 'sm:gap-3',
            4 => 'sm:gap-4',
            5 => 'sm:gap-5',
            6 => 'sm:gap-6',
            7 => 'sm:gap-7',
            8 => 'sm:gap-8',
            9 => 'sm:gap-9',
            10 => 'sm:gap-10',
            11 => 'sm:gap-11',
            12 => 'sm:gap-12',
        ],
        'md' => [
            0 => 'md:gap-0',
            1 => 'md:gap-1',
            2 => 'md:gap-2',
            3 => 'md:gap-3',
            4 => 'md:gap-4',
            5 => 'md:gap-5',
            6 => 'md:gap-6',
            7 => 'md:gap-7',
            8 => 'md:gap-8',
            9 => 'md:gap-9',
            10 => 'md:gap-10',
            11 => 'md:gap-11',
            12 => 'md:gap-12',
        ],
        'lg' => [
            0 => 'lg:gap-0',
            1 => 'lg:gap-1',
            2 => 'lg:gap-2',
            3 => 'lg:gap-3',
            4 => 'lg:gap-4',
            5 => 'lg:gap-5',
            6 => 'lg:gap-6',
            7 => 'lg:gap-7',
            8 => 'lg:gap-8',
            9 => 'lg:gap-9',
            10 => 'lg:gap-10',
            11 => 'lg:gap-11',
            12 => 'lg:gap-12',
        ],
        'xl' => [
            0 => 'xl:gap-0',
            1 => 'xl:gap-1',
            2 => 'xl:gap-2',
            3 => 'xl:gap-3',
            4 => 'xl:gap-4',
            5 => 'xl:gap-5',
            6 => 'xl:gap-6',
            7 => 'xl:gap-7',
            8 => 'xl:gap-8',
            9 => 'xl:gap-9',
            10 => 'xl:gap-10',
            11 => 'xl:gap-11',
            12 => 'xl:gap-12',
        ],
        'responsive' => [
            'gapSm' => 'sm',
            'gapMd' => 'md',
            'gapLg' => 'lg',
            'gapXl' => 'xl',
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Common Grid Column Size Classes
    |--------------------------------------------------------------------------
    |
    | Maps size values to Tailwind col-span-* classes.
    | All breakpoints are nested under the main 'size' key.
    |
    */

    'gridSize' => [
        'base' => [
            1 => 'col-span-1',
            2 => 'col-span-2',
            3 => 'col-span-3',
            4 => 'col-span-4',
            5 => 'col-span-5',
            6 => 'col-span-6',
            7 => 'col-span-7',
            8 => 'col-span-8',
            9 => 'col-span-9',
            10 => 'col-span-10',
            11 => 'col-span-11',
            12 => 'col-span-12',
        ],
        'sm' => [
            1 => 'sm:col-span-1',
            2 => 'sm:col-span-2',
            3 => 'sm:col-span-3',
            4 => 'sm:col-span-4',
            5 => 'sm:col-span-5',
            6 => 'sm:col-span-6',
            7 => 'sm:col-span-7',
            8 => 'sm:col-span-8',
            9 => 'sm:col-span-9',
            10 => 'sm:col-span-10',
            11 => 'sm:col-span-11',
            12 => 'sm:col-span-12',
        ],
        'md' => [
            1 => 'md:col-span-1',
            2 => 'md:col-span-2',
            3 => 'md:col-span-3',
            4 => 'md:col-span-4',
            5 => 'md:col-span-5',
            6 => 'md:col-span-6',
            7 => 'md:col-span-7',
            8 => 'md:col-span-8',
            9 => 'md:col-span-9',
            10 => 'md:col-span-10',
            11 => 'md:col-span-11',
            12 => 'md:col-span-12',
        ],
        'lg' => [
            1 => 'lg:col-span-1',
            2 => 'lg:col-span-2',
            3 => 'lg:col-span-3',
            4 => 'lg:col-span-4',
            5 => 'lg:col-span-5',
            6 => 'lg:col-span-6',
            7 => 'lg:col-span-7',
            8 => 'lg:col-span-8',
            9 => 'lg:col-span-9',
            10 => 'lg:col-span-10',
            11 => 'lg:col-span-11',
            12 => 'lg:col-span-12',
        ],
        'xl' => [
            1 => 'xl:col-span-1',
            2 => 'xl:col-span-2',
            3 => 'xl:col-span-3',
            4 => 'xl:col-span-4',
            5 => 'xl:col-span-5',
            6 => 'xl:col-span-6',
            7 => 'xl:col-span-7',
            8 => 'xl:col-span-8',
            9 => 'xl:col-span-9',
            10 => 'xl:col-span-10',
            11 => 'xl:col-span-11',
            12 => 'xl:col-span-12',
        ],
        'responsive' => [
            'sizeSm' => 'sm',
            'sizeMd' => 'md',
            'sizeLg' => 'lg',
            'sizeXl' => 'xl',
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Common Grid Column Start Classes
    |--------------------------------------------------------------------------
    |
    | Maps start values to Tailwind col-start-* classes.
    | All breakpoints are nested under the main 'start' key.
    |
    */

    'start' => [
        'base' => [
            1 => 'col-start-1',
            2 => 'col-start-2',
            3 => 'col-start-3',
            4 => 'col-start-4',
            5 => 'col-start-5',
            6 => 'col-start-6',
            7 => 'col-start-7',
            8 => 'col-start-8',
            9 => 'col-start-9',
            10 => 'col-start-10',
            11 => 'col-start-11',
            12 => 'col-start-12',
        ],
        'sm' => [
            1 => 'sm:col-start-1',
            2 => 'sm:col-start-2',
            3 => 'sm:col-start-3',
            4 => 'sm:col-start-4',
            5 => 'sm:col-start-5',
            6 => 'sm:col-start-6',
            7 => 'sm:col-start-7',
            8 => 'sm:col-start-8',
            9 => 'sm:col-start-9',
            10 => 'sm:col-start-10',
            11 => 'sm:col-start-11',
            12 => 'sm:col-start-12',
        ],
        'md' => [
            1 => 'md:col-start-1',
            2 => 'md:col-start-2',
            3 => 'md:col-start-3',
            4 => 'md:col-start-4',
            5 => 'md:col-start-5',
            6 => 'md:col-start-6',
            7 => 'md:col-start-7',
            8 => 'md:col-start-8',
            9 => 'md:col-start-9',
            10 => 'md:col-start-10',
            11 => 'md:col-start-11',
            12 => 'md:col-start-12',
        ],
        'lg' => [
            1 => 'lg:col-start-1',
            2 => 'lg:col-start-2',
            3 => 'lg:col-start-3',
            4 => 'lg:col-start-4',
            5 => 'lg:col-start-5',
            6 => 'lg:col-start-6',
            7 => 'lg:col-start-7',
            8 => 'lg:col-start-8',
            9 => 'lg:col-start-9',
            10 => 'lg:col-start-10',
            11 => 'lg:col-start-11',
            12 => 'lg:col-start-12',
        ],
        'xl' => [
            1 => 'xl:col-start-1',
            2 => 'xl:col-start-2',
            3 => 'xl:col-start-3',
            4 => 'xl:col-start-4',
            5 => 'xl:col-start-5',
            6 => 'xl:col-start-6',
            7 => 'xl:col-start-7',
            8 => 'xl:col-start-8',
            9 => 'xl:col-start-9',
            10 => 'xl:col-start-10',
            11 => 'xl:col-start-11',
            12 => 'xl:col-start-12',
        ],
        'responsive' => [
            'startSm' => 'sm',
            'startMd' => 'md',
            'startLg' => 'lg',
            'startXl' => 'xl',
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Common Grid Column Order Classes
    |--------------------------------------------------------------------------
    |
    | Maps order values to Tailwind order-* classes.
    | All breakpoints are nested under the main 'order' key.
    |
    */

    'order' => [
        'base' => [
            1 => 'order-1',
            2 => 'order-2',
            3 => 'order-3',
            4 => 'order-4',
            5 => 'order-5',
            6 => 'order-6',
            7 => 'order-7',
            8 => 'order-8',
            9 => 'order-9',
            10 => 'order-10',
            11 => 'order-11',
            12 => 'order-12',
            'first' => 'order-first',
            'last' => 'order-last',
            'none' => 'order-none',
        ],
        'sm' => [
            1 => 'sm:order-1',
            2 => 'sm:order-2',
            3 => 'sm:order-3',
            4 => 'sm:order-4',
            5 => 'sm:order-5',
            6 => 'sm:order-6',
            7 => 'sm:order-7',
            8 => 'sm:order-8',
            9 => 'sm:order-9',
            10 => 'sm:order-10',
            11 => 'sm:order-11',
            12 => 'sm:order-12',
            'first' => 'sm:order-first',
            'last' => 'sm:order-last',
            'none' => 'sm:order-none',
        ],
        'md' => [
            1 => 'md:order-1',
            2 => 'md:order-2',
            3 => 'md:order-3',
            4 => 'md:order-4',
            5 => 'md:order-5',
            6 => 'md:order-6',
            7 => 'md:order-7',
            8 => 'md:order-8',
            9 => 'md:order-9',
            10 => 'md:order-10',
            11 => 'md:order-11',
            12 => 'md:order-12',
            'first' => 'md:order-first',
            'last' => 'md:order-last',
            'none' => 'md:order-none',
        ],
        'lg' => [
            1 => 'lg:order-1',
            2 => 'lg:order-2',
            3 => 'lg:order-3',
            4 => 'lg:order-4',
            5 => 'lg:order-5',
            6 => 'lg:order-6',
            7 => 'lg:order-7',
            8 => 'lg:order-8',
            9 => 'lg:order-9',
            10 => 'lg:order-10',
            11 => 'lg:order-11',
            12 => 'lg:order-12',
            'first' => 'lg:order-first',
            'last' => 'lg:order-last',
            'none' => 'lg:order-none',
        ],
        'xl' => [
            1 => 'xl:order-1',
            2 => 'xl:order-2',
            3 => 'xl:order-3',
            4 => 'xl:order-4',
            5 => 'xl:order-5',
            6 => 'xl:order-6',
            7 => 'xl:order-7',
            8 => 'xl:order-8',
            9 => 'xl:order-9',
            10 => 'xl:order-10',
            11 => 'xl:order-11',
            12 => 'xl:order-12',
            'first' => 'xl:order-first',
            'last' => 'xl:order-last',
            'none' => 'xl:order-none',
        ],
        'responsive' => [
            'orderSm' => 'sm',
            'orderMd' => 'md',
            'orderLg' => 'lg',
            'orderXl' => 'xl',
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Common Decor Position Classes
    |--------------------------------------------------------------------------
    |
    | Maps position values for decorative elements (bottom, top, inline).
    | All breakpoints are nested under the main 'decorPosition' key.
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
    | Common Decor Absolute Classes
    |--------------------------------------------------------------------------
    |
    | Maps absolute/relative values for decorative elements per breakpoint.
    | All breakpoints are nested under the main 'decorAbsolute' key.
    |
    */

    'decorAbsolute' => [
        'base' => [
            true => 'absolute',
            false => 'relative',
        ],
        'sm' => [
            true => 'sm:absolute',
            false => 'sm:relative',
        ],
        'md' => [
            true => 'md:absolute',
            false => 'md:relative',
        ],
        'lg' => [
            true => 'lg:absolute',
            false => 'lg:relative',
        ],
        'xl' => [
            true => 'xl:absolute',
            false => 'xl:relative',
        ],
        'responsive' => [
            'absoluteSm' => 'sm',
            'absoluteMd' => 'md',
            'absoluteLg' => 'lg',
            'absoluteXl' => 'xl',
        ],
    ],
];