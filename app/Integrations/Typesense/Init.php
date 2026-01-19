<?php

namespace App\Integrations\Typesense;

use App\Integrations\Typesense\Clients\TypesenseClient;
use App\Integrations\Typesense\Console\Commands\IndexCommand;
use App\Integrations\Typesense\Console\Commands\ListCollectionsCommand;
use App\Integrations\Typesense\Console\Commands\SearchCommand;
use App\Integrations\Typesense\Hooks\PostSyncHooks;
use App\Integrations\Typesense\Hooks\SearchQueryHook;
use App\Integrations\Typesense\Services\TypesenseIndexer;
use App\Integrations\Typesense\Services\TypesenseSearchService;
use Illuminate\Support\ServiceProvider as BaseServiceProvider;

class Init extends BaseServiceProvider
{
    /**
     * Check if Typesense is enabled
     *
     * @return bool
     */
    protected function isEnabled(): bool
    {
        return (bool) config('typesense.enabled', true);
    }

    /**
     * Register any application services.
     *
     * @return void
     */
    public function register()
    {
        // Only register services if Typesense is enabled
        if (!$this->isEnabled()) {
            return;
        }

        // Register TypesenseClient as singleton with config from config file
        $this->app->singleton(TypesenseClient::class, function ($app) {
            $config = config('typesense', []);
            return new TypesenseClient($config);
        });

        // Register TypesenseIndexer as singleton
        $this->app->singleton(TypesenseIndexer::class);

        // Register TypesenseSearchService as singleton
        $this->app->singleton(TypesenseSearchService::class);

        // Register hooks (they register themselves in constructor)
        $this->app->singleton(PostSyncHooks::class);

        // Register SearchQueryHook as singleton
        $this->app->singleton(SearchQueryHook::class);
    }

    /**
     * Bootstrap any application services.
     *
     * @return void
     */
    public function boot()
    {
        // Only bootstrap if Typesense is enabled
        if (!$this->isEnabled()) {
            return;
        }

        // Register console commands
        if ($this->app->runningInConsole()) {
            $this->commands([
                IndexCommand::class,
                ListCollectionsCommand::class,
                SearchCommand::class,
            ]);
        }

        // Initialize hooks (they register themselves in constructor)
        $this->app->make(PostSyncHooks::class);
        $this->app->make(SearchQueryHook::class);
    }
}

