<?php

namespace App\Providers;

use App\Core\Theme;
use App\Core\Blocks;
use App\Core\Widgets;
use App\Core\DocumentSidebar;
use App\Services\IconService;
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

        // Register blocks service
        $this->app->singleton(Blocks::class);

        // Register widgets service
        $this->app->singleton(Widgets::class);

        // Register document sidebar service
        $this->app->singleton(DocumentSidebar::class);

        // Register icon service
        $this->app->singleton(IconService::class);

        // Register other service providers
        $this->app->register(AdminServiceProvider::class);
        $this->app->register(PostTypeServiceProvider::class);
        $this->app->register(TaxonomyServiceProvider::class);
        
        // Register integrations service provider (auto-loads all integration service providers)
        $this->app->register(IntegrationsServiceProvider::class);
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

        // Initialize blocks
        $this->app->make(Blocks::class);

        // Initialize widgets
        $this->app->make(Widgets::class);

        // Initialize document sidebar
        $this->app->make(DocumentSidebar::class);
    }
}
