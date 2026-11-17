<?php

/*
| Admin cleanup is opt-in. Both flags default off so a new site keeps the
| WordPress dashboard and the comments system.
|
| SLEAK_REMOVE_DASHBOARD=true removes the Dashboard menu.
| SLEAK_DISABLE_COMMENTS=true closes comments, hides the comments screen,
| and removes comment support from post types.
*/

return [
    'remove_dashboard' => (bool) env('SLEAK_REMOVE_DASHBOARD', false),
    'disable_comments' => (bool) env('SLEAK_DISABLE_COMMENTS', false),
];
