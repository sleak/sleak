<?php

namespace App\Features\Search;

use App\Features\Search\Livewire\AdvancedSearch;
use App\Features\Search\Livewire\Search;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\ServiceProvider as BaseServiceProvider;
use Livewire\Livewire;

class Init extends BaseServiceProvider
{
    /**
     * Register any application services.
     *
     * @return void
     */
    public function register()
    {
        $this->mergeConfigFrom(__DIR__.'/config/search.php', 'search');
    }

    /**
     * Bootstrap any application services.
     *
     * @return void
     */
    public function boot()
    {
        $this->loadViewsFrom(__DIR__.'/resources/views', 'search');

        if (class_exists(Livewire::class)) {
            Livewire::component('search', Search::class);
            Livewire::component('advanced-search', AdvancedSearch::class);
        }

        $this->registerRoutes();
    }

    /**
     * Register the public search page.
     */
    protected function registerRoutes(): void
    {
        if ($this->app->routesAreCached()) {
            return;
        }

        Route::get('sok/{query?}', function ($query = null) {
            return view('search::page', ['query' => $query]);
        })
            ->where('query', '[^/]+')
            ->name('search.sv');
    }
}
