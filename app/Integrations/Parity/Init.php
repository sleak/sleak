<?php

namespace App\Integrations\Parity;

use Illuminate\Support\ServiceProvider;

class Init extends ServiceProvider
{
    public function boot(): void
    {
        Transforms::register();

        // Dual-driver: keep editor.alpine = suppress (package default).
        // Frontend Alpine owns published interaction; Gutenberg uses React /
        // block attributes / context. Do not emit Alpine attrs into the canvas.
    }
}
