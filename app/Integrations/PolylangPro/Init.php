<?php

namespace App\Integrations\PolylangPro;

use Illuminate\Support\ServiceProvider as BaseServiceProvider;

class Init extends BaseServiceProvider
{
    /**
     * Register any application services.
     *
     * @return void
     */
    public function register()
    {
        //
    }

    /**
     * Bootstrap any application services.
     *
     * @return void
     */
    public function boot()
    {
        //
    }

    /**
     * Check if Polylang Pro is installed and active.
     *
     * @return bool
     */
    public static function isInstalled(): bool
    {
        return function_exists('pll_current_language') && function_exists('pll_set_post_language');
    }
}

