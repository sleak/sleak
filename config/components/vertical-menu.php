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
    | Classes applied to the stretched link overlay.
    |
    */

    'link' => [
        'base' => 'absolute inset-0 z-10 rounded-xl bg-transparent focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2',
        'activeFocus' => 'focus-visible:outline-black',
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
            'focus' => 'focus-visible:outline-primary-500',
        ],
        'secondary' => [
            'base' => 'bg-secondary-100',
            'hover' => 'hover:bg-secondary-200',
            'active' => 'bg-secondary-800 hover:bg-secondary-700',
            'focus' => 'focus-visible:outline-secondary-500',
        ],
        'success' => [
            'base' => 'bg-success-100',
            'hover' => 'hover:bg-success-200',
            'active' => 'bg-success-800 hover:bg-success-700',
            'focus' => 'focus-visible:outline-success-500',
        ],
        'warning' => [
            'base' => 'bg-warning-100',
            'hover' => 'hover:bg-warning-200',
            'active' => 'bg-warning-800 hover:bg-warning-700',
            'focus' => 'focus-visible:outline-warning-500',
        ],
        'danger' => [
            'base' => 'bg-danger-100',
            'hover' => 'hover:bg-danger-200',
            'active' => 'bg-danger-800 hover:bg-danger-700',
            'focus' => 'focus-visible:outline-danger-500',
        ],
        'gray' => [
            'base' => 'bg-gray-100',
            'hover' => 'hover:bg-gray-200',
            'active' => 'bg-gray-800 hover:bg-gray-700',
            'focus' => 'focus-visible:outline-gray-500',
        ],
    ],
];
