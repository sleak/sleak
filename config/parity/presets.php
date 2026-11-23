<?php

/*
|--------------------------------------------------------------------------
| Parity presets
|--------------------------------------------------------------------------
|
| Merges the class maps that ->preset() reads.
|
*/

return array_merge(
    require __DIR__.'/presets/spacing.php',
    require __DIR__.'/presets/grid.php',
    require __DIR__.'/presets/layout.php',
    require __DIR__.'/presets/carousel.php',
);
