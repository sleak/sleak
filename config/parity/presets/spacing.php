<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Vertical spacing (space-y-*)
    |--------------------------------------------------------------------------
    |
    | Used via ->preset('verticalSpacing'). When verticalSpacingNested
    | is also defined, Parity applies both maps (frontend + Gutenberg editor).
    |
    */

    'verticalSpacing' => [
        'none' => 'space-y-none',
        'subtle' => 'space-y-subtle',
        'compact' => 'space-y-compact',
        'default' => 'space-y-default',
        'relaxed' => 'space-y-relaxed',
        'large' => 'space-y-large',
    ],

    /*
    |--------------------------------------------------------------------------
    | Vertical spacing nested (space-nested-y-*)
    |--------------------------------------------------------------------------
    |
    | Companion map for Gutenberg editor wrappers. Styles live in
    | resources/css/_editor/_space-nested.scss (editor-only).
    |
    */

    'verticalSpacingNested' => [
        'none' => 'space-nested-y-none',
        'subtle' => 'space-nested-y-subtle',
        'compact' => 'space-nested-y-compact',
        'default' => 'space-nested-y-default',
        'relaxed' => 'space-nested-y-relaxed',
        'large' => 'space-nested-y-large',
    ],
];
