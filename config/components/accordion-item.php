<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Accordion Item Base Classes
    |--------------------------------------------------------------------------
    |
    | Base classes applied to accordion item wrapper.
    |
    */

    'base' => 'relative',

    /*
    |--------------------------------------------------------------------------
    | Accordion Item Boxed Variant
    |--------------------------------------------------------------------------
    |
    | Classes applied based on boxed setting.
    |
    */

    'boxed' => [
        'true' => 'overflow-hidden border border-gray-200 bg-white text-gray-900 shadow-sm first:rounded-t-xl last:rounded-b-xl first:border-t last:border-b -mt-px first:mt-0 contrast-more:border-black',
        'false' => 'bg-transparent text-gray-900',
    ],

    /*
    |--------------------------------------------------------------------------
    | Accordion Item Trigger Classes
    |--------------------------------------------------------------------------
    |
    | Classes applied to the accordion trigger button.
    |
    */

    'trigger' => [
        'base' => 'flex w-full items-center justify-between gap-4 text-left font-semibold transition-colors duration-200 motion-reduce:transition-none focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary-500 focus-visible:ring-inset focus-visible:ring-offset-0',
        'boxed' => [
            'true' => 'px-5 py-4 text-gray-800 bg-white hover:bg-gray-100/70 focus-visible:ring-2',
            'false' => 'px-0 py-3 text-gray-800 hover:text-gray-900 focus-visible:ring-offset-0',
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Accordion Item Trigger Active Classes
    |--------------------------------------------------------------------------
    |
    | Classes applied to trigger when item is open.
    |
    */

    'triggerActive' => [
        'base' => 'font-bold text-gray-900',
        'boxed' => [
            'true' => '!bg-gray-100/70',
            'false' => '',
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Accordion Item Icon Classes
    |--------------------------------------------------------------------------
    |
    | Classes applied to the accordion icon.
    |
    */

    'icon' => 'size-5 shrink-0 transition-transform duration-200 motion-reduce:transition-none text-current/70',

    /*
    |--------------------------------------------------------------------------
    | Accordion Item Content Classes
    |--------------------------------------------------------------------------
    |
    | Classes applied to the accordion content wrapper.
    |
    */

    'content' => [
        'base' => 'w-full',
        'boxed' => [
            'true' => 'px-5 pt-0',
            'false' => 'px-0 pt-0',
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Accordion Item Content Inner Classes
    |--------------------------------------------------------------------------
    |
    | Classes applied to the accordion content inner wrapper.
    |
    */

    'contentInner' => [
        'base' => 'leading-relaxed space-y-3 space-nested-y-3',
        'boxed' => [
            'true' => 'py-5',
            'false' => 'pb-4',
        ],
    ],
];

