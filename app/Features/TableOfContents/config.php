<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Table of Contents Base Classes
    |--------------------------------------------------------------------------
    |
    | Base classes applied to table of contents wrapper.
    |
    */

    'base' => 'flex flex-col space-y-subtle w-full relative',

    /*
    |--------------------------------------------------------------------------
    | Table of Contents Item Wrapper Classes
    |--------------------------------------------------------------------------
    |
    | Classes applied to individual TOC item wrappers.
    |
    */

    'item' => [
        'wrapper' => '',
    ],

    /*
    |--------------------------------------------------------------------------
    | Table of Contents Link Classes
    |--------------------------------------------------------------------------
    |
    | Classes applied to TOC links.
    |
    */

    'link' => [
        'base' => 'block py-2 pl-6 pr-3 text-base font-medium text-secondary hover:text-primary transition-colors duration-150 relative',
        'focus' => 'focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-border-strong',
    ],
];
