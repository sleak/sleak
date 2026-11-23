<?php

namespace App\Integrations\Parity;

use Illuminate\Support\ServiceProvider;

class Init extends ServiceProvider
{
    public function boot(): void
    {
        Transforms::register();

        // Dual-driver: keep editor.alpine = suppress (package default).
        // Published pages run @parity/alpine. The canvas boots that plugin for
        // server-rendered HTML and skips roots marked data-parity-owner="react".
    }
}
