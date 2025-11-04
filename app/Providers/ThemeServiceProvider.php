<?php

namespace App\Providers;

use App\Core\Theme;
use Roots\Acorn\Sage\SageServiceProvider;

class ThemeServiceProvider extends SageServiceProvider
{
    /**
     * Register any application services.
     *
     * @return void
     */
    public function register()
    {
        parent::register();

        // Register theme service
        $this->app->singleton(Theme::class);

        // Register other service providers
        $this->app->register(AdminServiceProvider::class);
    }

    /**
     * Bootstrap any application services.
     *
     * @return void
     */
    public function boot()
    {
        parent::boot();

        // Initialize theme setup
        $this->app->make(Theme::class);
    }
}
