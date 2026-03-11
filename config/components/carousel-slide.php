<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Carousel Slide Base Classes
    |--------------------------------------------------------------------------
    |
    | Base classes applied to all carousel slides.
    |
    */

    'base' => 'min-w-0 px-1',

    /*
    |--------------------------------------------------------------------------
    | Carousel Slide Size Classes
    |--------------------------------------------------------------------------
    |
    | Maps size values to Tailwind flex-[0_0_X%] classes.
    | All breakpoints are nested under the main 'size' key.
    |
    */

    'size' => [
        'base' => [
            25 => 'flex-[0_0_25%]',
            33 => 'flex-[0_0_33.333%]',
            50 => 'flex-[0_0_50%]',
            80 => 'flex-[0_0_80%]',
            100 => 'flex-[0_0_100%]',
            'offset-25' => 'flex-[0_0_calc(25%-1.5rem)]',
            'offset-33' => 'flex-[0_0_calc(33.333%-1.5rem)]',
            'offset-50' => 'flex-[0_0_calc(50%-1.5rem)]',
            'offset-80' => 'flex-[0_0_calc(80%-1.5rem)]',
            'offset-100' => 'flex-[0_0_calc(100%-1.5rem)]',
        ],
        'sm' => [
            25 => 'sm:flex-[0_0_25%]',
            33 => 'sm:flex-[0_0_33.333%]',
            50 => 'sm:flex-[0_0_50%]',
            80 => 'sm:flex-[0_0_80%]',
            100 => 'sm:flex-[0_0_100%]',
            'offset-25' => 'sm:flex-[0_0_calc(25%-1.5rem)]',
            'offset-33' => 'sm:flex-[0_0_calc(33.333%-1.5rem)]',
            'offset-50' => 'sm:flex-[0_0_calc(50%-1.5rem)]',
            'offset-80' => 'sm:flex-[0_0_calc(80%-1.5rem)]',
            'offset-100' => 'sm:flex-[0_0_calc(100%-1.5rem)]',
        ],
        'md' => [
            25 => 'md:flex-[0_0_25%]',
            33 => 'md:flex-[0_0_33.333%]',
            50 => 'md:flex-[0_0_50%]',
            80 => 'md:flex-[0_0_80%]',
            100 => 'md:flex-[0_0_100%]',
            'offset-25' => 'md:flex-[0_0_calc(25%-1.5rem)]',
            'offset-33' => 'md:flex-[0_0_calc(33.333%-1.5rem)]',
            'offset-50' => 'md:flex-[0_0_calc(50%-1.5rem)]',
            'offset-80' => 'md:flex-[0_0_calc(80%-1.5rem)]',
            'offset-100' => 'md:flex-[0_0_calc(100%-1.5rem)]',
        ],
        'lg' => [
            25 => 'lg:flex-[0_0_25%]',
            33 => 'lg:flex-[0_0_33.333%]',
            50 => 'lg:flex-[0_0_50%]',
            80 => 'lg:flex-[0_0_80%]',
            100 => 'lg:flex-[0_0_100%]',
            'offset-25' => 'lg:flex-[0_0_calc(25%-1.5rem)]',
            'offset-33' => 'lg:flex-[0_0_calc(33.333%-1.5rem)]',
            'offset-50' => 'lg:flex-[0_0_calc(50%-1.5rem)]',
            'offset-80' => 'lg:flex-[0_0_calc(80%-1.5rem)]',
            'offset-100' => 'lg:flex-[0_0_calc(100%-1.5rem)]',
        ],
        'xl' => [
            25 => 'xl:flex-[0_0_25%]',
            33 => 'xl:flex-[0_0_33.333%]',
            50 => 'xl:flex-[0_0_50%]',
            80 => 'xl:flex-[0_0_80%]',
            100 => 'xl:flex-[0_0_100%]',
            'offset-25' => 'xl:flex-[0_0_calc(25%-1.5rem)]',
            'offset-33' => 'xl:flex-[0_0_calc(33.333%-1.5rem)]',
            'offset-50' => 'xl:flex-[0_0_calc(50%-1.5rem)]',
            'offset-80' => 'xl:flex-[0_0_calc(80%-1.5rem)]',
            'offset-100' => 'xl:flex-[0_0_calc(100%-1.5rem)]',
        ],
        'responsive' => [
            'sizeSm' => 'sm',
            'sizeMd' => 'md',
            'sizeLg' => 'lg',
            'sizeXl' => 'xl',
        ],
    ],
];

