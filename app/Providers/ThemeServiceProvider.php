<?php

namespace App\Providers;

use App\Editor\Config;
use App\Console\Commands\LegacyScanCommand;
use App\Console\Commands\ViewComponentMakeCommand;
use App\Exceptions\Handler;
use App\Styleguide\Catalog;
use App\View\Chrome\RouteMeta;
use App\Services\IconService;
use App\Services\RouteService;
use App\View\Chrome\Breadcrumbs;
use App\View\Chrome\Header;
use App\View\EntryResolver;
use Illuminate\Contracts\Debug\ExceptionHandler;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Route;
use Sleak\Query\Events\PostTypeRegistered;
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

        // Classify type roles as font size so Tailwind Merge keeps them
        // next to a text color such as text-button-*-text. The classification
        // does not allow those roles on component chrome. Buttons, fields,
        // and links use the Tailwind steps text-xs through text-9xl.
        // Type roles belong on content: headings, preamble, body, and captions.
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

        // Register icon service
        $this->app->singleton(IconService::class);

        // Register route service
        $this->app->singleton(RouteService::class);

        // Register header service
        $this->app->singleton(Header::class);

        // Register breadcrumbs service
        $this->app->singleton(Breadcrumbs::class);

        // Register route SEO service
        $this->app->singleton(RouteMeta::class);

        $this->app->register(AdminServiceProvider::class);

        // Register integrations service provider (auto-loads all integration service providers)
        $this->app->register(IntegrationsServiceProvider::class);

        // Register features service provider (auto-loads all feature service providers)
        $this->app->register(FeaturesServiceProvider::class);

        $this->app->register(\App\PostTypes\Panels\Support\Init::class);

        // Register custom exception handler
        $this->app->singleton(ExceptionHandler::class, Handler::class);

        // Before query boots registration classes, so entry views are not missed.
        Event::listen(PostTypeRegistered::class, function (PostTypeRegistered $event) {
            EntryResolver::register($event->postType->slug(), $event->postType->entryViews());
        });
    }

    /**
     * Bootstrap any application services.
     *
     * @return void
     */
    public function boot()
    {
        parent::boot();

        $this->registerStyleguide();

        if ($this->app->runningInConsole()) {
            $this->commands([
                LegacyScanCommand::class,
                ViewComponentMakeCommand::class,
            ]);
        }

        if (function_exists('add_filter')) {
            add_filter('sleak/editor/config', function ($config, $withIconSvg = false) {
                return $this->app->make(Config::class)->build((bool) $withIconSvg);
            }, 5, 2);
        }

        // Initialize header settings resolver
        $this->app->make(Header::class);

        // Initialize breadcrumbs (shares variable automatically)
        $this->app->make(Breadcrumbs::class);

        // Initialize route SEO (registers WordPress filters)
        $this->app->make(RouteMeta::class);
    }

    /**
     * The styleguide is core theme chrome, available outside production.
     */
    protected function registerStyleguide(): void
    {
        // <x-styleguide::example> and other styleguide-only anonymous components.
        Blade::anonymousComponentPath(resource_path('views/styleguide'), 'styleguide');

        if ($this->app->routesAreCached()) {
            return;
        }

        if (function_exists('wp_get_environment_type') && wp_get_environment_type() === 'production') {
            return;
        }

        Route::get('styleguide', function () {
            return view('styleguide.page', [
                'catalog' => Catalog::groups(),
            ]);
        })->name('styleguide');
    }
}
