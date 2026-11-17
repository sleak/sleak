<?php

namespace App\Providers;

use App\Blocks\Blocks;
use App\Console\Commands\LegacyScanCommand;
use App\Core\Theme;
use App\Core\Widgets;
use App\Exceptions\Handler;
use App\Routing\RouteSeo;
use App\Services\IconService;
use App\Services\RouteService;
use App\View\Chrome\Breadcrumbs;
use App\View\Chrome\DocumentSidebar;
use App\View\Chrome\Header;
use Illuminate\Contracts\Debug\ExceptionHandler;
use Roots\Acorn\Sage\SageServiceProvider;
use TailwindMerge\Support\Config as TailwindMergeConfig;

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

        // Semantic spacing, radius, and type names have to stay in their own
        // groups. Otherwise text-body is treated as a text color and dropped
        // when a button also sets text-button-*-text.
        if (class_exists(TailwindMergeConfig::class)) {
            $fontSize = [
                'caption', 'interface', 'body', 'preamble',
                'heading-sm', 'heading-md', 'heading-lg', 'heading-xl',
                'display-sm', 'display-md', 'display-lg', 'display-xl', 'display-2xl',
            ];

            TailwindMergeConfig::setAdditionalConfig([
                'theme' => [
                    'spacing' => [
                        'none', 'subtle', 'compact', 'default', 'relaxed', 'large',
                    ],
                    'borderRadius' => ['subtle', 'default', 'large', 'pill'],
                ],
                'classGroups' => [
                    'font-size' => [['text' => $fontSize]],
                ],
            ]);

            config(['parity.classes.fontSize' => $fontSize]);
        }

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

        // Register route service
        $this->app->singleton(RouteService::class);

        // Register header service
        $this->app->singleton(Header::class);

        // Register breadcrumbs service
        $this->app->singleton(Breadcrumbs::class);

        // Register route SEO service
        $this->app->singleton(RouteSeo::class);

        // Taxonomies must be registered before post types (post types declare taxonomy support)
        $this->app->register(AdminServiceProvider::class);
        $this->app->register(TaxonomyServiceProvider::class);
        $this->app->register(PostTypeServiceProvider::class);

        // Register integrations service provider (auto-loads all integration service providers)
        $this->app->register(IntegrationsServiceProvider::class);

        // Register features service provider (auto-loads all feature service providers)
        $this->app->register(FeaturesServiceProvider::class);

        // Register custom exception handler
        $this->app->singleton(ExceptionHandler::class, Handler::class);
    }

    /**
     * Bootstrap any application services.
     *
     * @return void
     */
    public function boot()
    {
        parent::boot();

        if ($this->app->runningInConsole()) {
            $this->commands([
                LegacyScanCommand::class,
            ]);
        }

        // Initialize theme setup
        $this->app->make(Theme::class);

        // Initialize blocks
        $this->app->make(Blocks::class);

        // Initialize widgets
        $this->app->make(Widgets::class);

        // Initialize document sidebar
        $this->app->make(DocumentSidebar::class);

        // Initialize header settings resolver
        $this->app->make(Header::class);

        // Initialize breadcrumbs (shares variable automatically)
        $this->app->make(Breadcrumbs::class);

        // Initialize route SEO (registers WordPress filters)
        $this->app->make(RouteSeo::class);
    }
}
