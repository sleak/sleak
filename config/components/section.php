<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Section Base Classes
    |--------------------------------------------------------------------------
    |
    | Base classes applied to all sections.
    |
    */

    'base' => 'relative',

    /*
    |--------------------------------------------------------------------------
    | Section Theme Color Classes
    |--------------------------------------------------------------------------
    |
    | Maps theme color values to Tailwind background classes.
    |
    */

    'themeColor' => [
        'primary' => 'bg-primary-50',
        'secondary' => 'bg-secondary-50',
        'dark' => 'bg-gray-100 dark',
        'light' => 'bg-gray-100',
    ],

    /*
    |--------------------------------------------------------------------------
    | Section Size Classes (Padding)
    |--------------------------------------------------------------------------
    |
    | Maps size values to Tailwind padding-y classes.
    |
    */

    'size' => [
        'xs' => 'py-4',
        'sm' => 'py-6',
        'md' => 'py-8',
        'lg' => 'py-12',
        'xl' => 'py-16',
        '2xl' => 'py-20',
    ],

    /*
    |--------------------------------------------------------------------------
    | Section Full Height Classes
    |--------------------------------------------------------------------------
    |
    | Maps full height options to Tailwind min-height classes.
    |
    */

    'fullHeight' => [
        'withHeader' => 'min-h-[calc(100vh-70px)]',
        'withoutHeader' => 'min-h-screen',
    ],

    /*
    |--------------------------------------------------------------------------
    | Section Min Height Classes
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
    | Section Flex Class
    |--------------------------------------------------------------------------
    |
    | Applied when justify or verticalAlign is set.
    |
    */

    'flex' => 'flex',

    /*
    |--------------------------------------------------------------------------
    | Section Overlay Base Classes
    |--------------------------------------------------------------------------
    |
    | Base classes for overlay functionality.
    |
    */

    'overlayBase' => 'relative before:absolute before:inset-0 before:z-10 overflow-hidden',

    /*
    |--------------------------------------------------------------------------
    | Section Overlay Classes
    |--------------------------------------------------------------------------
    |
    | Maps overlay values to Tailwind overlay classes.
    |
    */

    'overlay' => [
        'default' => 'before:bg-black/35 dark:before:bg-white/35',
        'bottom' => 'before:bg-gradient-to-t before:from-black/35 before:to-transparent dark:before:from-white/35',
        'top' => 'before:bg-gradient-to-b before:from-black/35 before:to-transparent dark:before:from-white/35',
    ],

    /*
    |--------------------------------------------------------------------------
    | Section Background Image Classes
    |--------------------------------------------------------------------------
    |
    | Classes applied when background image is set.
    |
    */

    'backgroundImage' => 'bg-cover bg-center bg-no-repeat',

    /*
    |--------------------------------------------------------------------------
    | Section Contrast Border Classes
    |--------------------------------------------------------------------------
    |
    | Classes applied for contrast mode borders.
    |
    */

    'contrastBorder' => 'contrast-more:border contrast-more:border-black',

    /*
    |--------------------------------------------------------------------------
    | Section Content Width Classes
    |--------------------------------------------------------------------------
    |
    | Maps content width values to Tailwind max-width classes.
    |
    */

    'contentWidth' => [
        'wide' => 'max-w-7xl mx-auto',
        'boxed' => 'max-w-6xl mx-auto',
        '' => 'max-w-6xl mx-auto',
    ],

    /*
    |--------------------------------------------------------------------------
    | Section Dark Mode Class
    |--------------------------------------------------------------------------
    |
    | Class applied for dark mode.
    |
    */

    'dark' => 'dark',

    /*
    |--------------------------------------------------------------------------
    | Section Container Base Classes
    |--------------------------------------------------------------------------
    |
    | Base classes for section container.
    |
    */

    'containerBase' => 'px-4 md:px-6 lg:px-8 mx-auto',


    /*
    |--------------------------------------------------------------------------
    | Section Container Overlay Classes
    |--------------------------------------------------------------------------
    |
    | Classes applied to container when overlay is present.
    |
    */

    'containerOverlay' => 'relative z-10',
];

