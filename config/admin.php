<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Admin cleanup
    |--------------------------------------------------------------------------
    |
    | Both flags default off so a new site keeps the WordPress dashboard
    | and the comments system. SLEAK_REMOVE_DASHBOARD removes the Dashboard
    | menu. SLEAK_DISABLE_COMMENTS closes comments, hides the comments
    | screen, and removes comment support from post types.
    |
    */

    'remove_dashboard' => (bool) env('SLEAK_REMOVE_DASHBOARD', false),
    'disable_comments' => (bool) env('SLEAK_DISABLE_COMMENTS', false),
];
