<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Admin cleanup
    |--------------------------------------------------------------------------
    |
    | Both flags default on so a new site doesn't keep the WordPress dashboard
    | and the comments system.
    |
    */

    'remove_dashboard' => (bool) true,
    'disable_comments' => (bool) true,
];
