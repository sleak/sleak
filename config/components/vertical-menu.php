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

    'base' => 'flex flex-col space-y-compact w-full',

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
        'default' => 'relative group flex w-full items-center gap-x-default rounded-large pl-2 py-2 pr-4 text-preamble font-semibold text-primary transition-colors duration-150 contrast-more:ring-1 contrast-more:ring-contrast underline-offset-3 hover:underline focus-within:underline',
        'sm' => 'relative group flex w-full items-center gap-x-compact py-0.5 text-body font-medium transition-colors duration-150 underline-offset-3 hover:underline focus-within:underline',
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
        'base' => 'flex-1 min-w-0 after:absolute after:inset-0 after:z-10 after:rounded-large after:bg-transparent underline-offset-3 hover:underline focus-visible:outline-none focus-visible:underline focus-visible:after:ring-2 focus-visible:after:ring-offset-2',
        'activeFocus' => 'focus-visible:after:ring-contrast',
        'arrowSm' => 'text-faint contrast-more:text-contrast',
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
        'default' => 'ml-auto z-20 flex-none transition-transform duration-200 group-hover:text-on-inverse',
        'sm' => 'ml-auto -mr-1.5 z-20 flex-none transition-transform duration-200',
        'inactive' => 'text-primary',
        'active' => 'text-on-inverse',
        'activeSm' => 'text-contrast',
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
            'default' => 'mt-4 mb-3 pr-4 flex flex-col space-y-compact',
            'sm' => 'mt-3 mb-2 flex flex-col space-y-compact',
        ],
        'list' => 'flex flex-col space-y-compact pl-5',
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
            'base' => 'bg-brand-primary-subtle',
            'hover' => 'hover:bg-brand-primary hover:text-on-inverse',
            'active' => 'bg-brand-primary-deep hover:bg-brand-primary-darker',
            'focus' => 'focus-visible:after:ring-accent',
        ],
        'secondary' => [
            'base' => 'bg-brand-secondary-subtle',
            'hover' => 'hover:bg-brand-secondary hover:text-on-inverse',
            'active' => 'bg-brand-secondary-deep hover:bg-brand-secondary-darker',
            'focus' => 'focus-visible:after:ring-brand-secondary',
        ],
        'success' => [
            'base' => 'bg-brand-success-subtle',
            'hover' => 'hover:bg-brand-success hover:text-on-inverse',
            'active' => 'bg-brand-success-deep hover:bg-brand-success-darker',
            'focus' => 'focus-visible:after:ring-brand-success',
        ],
        'warning' => [
            'base' => 'bg-brand-warning-subtle',
            'hover' => 'hover:bg-brand-warning hover:text-on-inverse',
            'active' => 'bg-brand-warning-deep hover:bg-brand-warning-darker',
            'focus' => 'focus-visible:after:ring-brand-warning',
        ],
        'danger' => [
            'base' => 'bg-brand-error-subtle',
            'hover' => 'hover:bg-brand-error hover:text-on-inverse',
            'active' => 'bg-brand-error-deep hover:bg-brand-error-darker',
            'focus' => 'focus-visible:after:ring-brand-error',
        ],
        'gray' => [
            'base' => 'bg-subtle',
            'hover' => 'hover:bg-muted',
            'active' => 'bg-inverse hover:bg-inverse',
            'focus' => 'focus-visible:after:ring-border-subtle',
        ],
    ],
];
