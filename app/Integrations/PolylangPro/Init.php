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
        if (! static::isInstalled()) {
            return;
        }

        $this->app->singleton(LivewireLanguageSync::class);
        $this->app->singleton(WidgetBlockEditorScriptDeps::class);
    }

    /**
     * Bootstrap any application services.
     *
     * @return void
     */
    public function boot()
    {
        if (! static::isInstalled()) {
            return;
        }

        // Instantiate so the class can register its Livewire hook in its constructor.
        $this->app->make(LivewireLanguageSync::class);

        $this->app->make(WidgetBlockEditorScriptDeps::class)->register();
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