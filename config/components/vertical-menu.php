<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Vertical Menu Base Classes
    |--------------------------------------------------------------------------
    |
    | Base classes applied to vertical menu wrapper.
    |
    */

    'base' => 'flex flex-col space-y-2 w-full',

    /*
    |--------------------------------------------------------------------------
    | Vertical Menu Item Wrapper Classes
    |--------------------------------------------------------------------------
    |
    | Classes applied to individual menu item wrappers.
    |
    */

    'item' => [
        'wrapper' => 'flex flex-col',
    ],

    /*
    |--------------------------------------------------------------------------
    | Vertical Menu Content Wrapper Classes
    |--------------------------------------------------------------------------
    |
    | Classes applied to the content wrapper (icon, text, arrow) for menu items.
    |
    */

    'contentWrapper' => [
        'default' => 'relative group flex w-full items-center gap-x-4 rounded-xl pl-2 py-2 pr-4 text-lg font-semibold text-gray-900 transition-colors duration-150 contrast-more:ring-1 contrast-more:ring-black underline-offset-3 hover:underline focus-within:underline',
        'sm' => 'relative group flex w-full items-center gap-x-2 py-0.5 text-base font-medium transition-colors duration-150 underline-offset-3 hover:underline focus-within:underline',
    ],

    /*
    |--------------------------------------------------------------------------
    | Vertical Menu Link Classes
    |--------------------------------------------------------------------------
    |
    | Stretched hit area via ::after (visible label lives in the anchor; WCAG).
    | Parent content wrapper must stay `relative`; do not add `relative` on the anchor
    | or the pseudo will not cover the full row.
    |
    */

    'link' => [
        'base' => 'flex-1 min-w-0 after:absolute after:inset-0 after:z-10 after:rounded-xl after:bg-transparent underline-offset-3 hover:underline focus-visible:outline-none focus-visible:underline focus-visible:after:ring-2 focus-visible:after:ring-offset-2',
        'activeFocus' => 'focus-visible:after:ring-black',
        'arrowSm' => 'text-gray-300 contrast-more:text-black',
    ],

    /*
    |--------------------------------------------------------------------------
    | Vertical Menu Toggle Button Classes
    |--------------------------------------------------------------------------
    |
    | Classes applied to the toggle button for items with children.
    |
    */

    'toggle' => [
        'default' => 'ml-auto z-20 flex-none transition-transform duration-200',
        'sm' => 'ml-auto -mr-1.5 z-20 flex-none transition-transform duration-200',
        'inactive' => 'text-gray-900',
        'active' => 'text-white',
        'activeSm' => 'text-black',
    ],

    /*
    |--------------------------------------------------------------------------
    | Vertical Menu Children Wrapper Classes
    |--------------------------------------------------------------------------
    |
    | Classes applied to children wrapper and list containers.
    |
    */

    'children' => [
        'wrapper' => [
            'default' => 'mt-4 mb-3 pr-4 flex flex-col space-y-2',
            'sm' => 'mt-3 mb-2 flex flex-col space-y-2',
        ],
        'list' => 'flex flex-col space-y-2 pl-5',
    ],

    /*
    |--------------------------------------------------------------------------
    | Vertical Menu Color Classes
    |--------------------------------------------------------------------------
    |
    | Color mappings for menu items with base, hover, active, and focus states.
    |
    */

    'colors' => [
        'primary' => [
            'base' => 'bg-primary-100',
            'hover' => 'hover:bg-primary-200',
            'active' => 'bg-primary-800 hover:bg-primary-700',
            'focus' => 'focus-visible:after:ring-primary-500',
        ],
        'secondary' => [
            'base' => 'bg-secondary-100',
            'hover' => 'hover:bg-secondary-200',
            'active' => 'bg-secondary-800 hover:bg-secondary-700',
            'focus' => 'focus-visible:after:ring-secondary-500',
        ],
        'success' => [
            'base' => 'bg-green-100',
            'hover' => 'hover:bg-green-200',
            'active' => 'bg-green-800 hover:bg-green-700',
            'focus' => 'focus-visible:after:ring-green-500',
        ],
        'warning' => [
            'base' => 'bg-orange-100',
            'hover' => 'hover:bg-orange-200',
            'active' => 'bg-orange-800 hover:bg-orange-700',
            'focus' => 'focus-visible:after:ring-orange-500',
        ],
        'danger' => [
            'base' => 'bg-red-100',
            'hover' => 'hover:bg-red-200',
            'active' => 'bg-red-800 hover:bg-red-700',
            'focus' => 'focus-visible:after:ring-red-500',
        ],
        'gray' => [
            'base' => 'bg-gray-100',
            'hover' => 'hover:bg-gray-200',
            'active' => 'bg-gray-800 hover:bg-gray-700',
            'focus' => 'focus-visible:after:ring-gray-500',
        ],
    ],
];
