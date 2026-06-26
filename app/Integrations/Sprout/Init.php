<?php

namespace App\Integrations\Sprout;

use Illuminate\Support\ServiceProvider;

class Init extends ServiceProvider
{
    public function boot(): void
    {
        Transforms::register();
    }
}
