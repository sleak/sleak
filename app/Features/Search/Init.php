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
     * Bootstrap any application services.
     *
     * @return void
     */
    public function boot()
    {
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

        $search = function ($query = null) {
            return view('features.search.page', ['query' => $query]);
        };

        Route::get('search/{query?}', $search)
            ->where('query', '[^/]+')
            ->name('search');

        Route::get('sok/{query?}', $search)
            ->where('query', '[^/]+')
            ->name('search.sv');
    }
}
