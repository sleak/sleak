<?php

namespace App\Features\TableOfContents;

use Illuminate\Support\Facades\Blade;
use Illuminate\Support\ServiceProvider;
use Log1x\AcfComposer\AcfComposer;

class Init extends ServiceProvider
{
    /**
     * Register any application services.
     *
     * @return void
     */
    public function register()
    {
        $this->mergeConfigFrom(__DIR__.'/config.php', 'table-of-contents');

        $this->registerDocumentSettings();
    }

    /**
     * Bootstrap any application services.
     *
     * @return void
     */
    public function boot()
    {
        Blade::component('features.table-of-contents', TableOfContents::class);

        if (! function_exists('add_filter')) {
            return;
        }

        add_filter('the_content', [TableOfContents::class, 'addIdToHeadingTags']);
        add_filter('body_attributes', [TableOfContents::class, 'bodyAttributes']);
    }

    /**
     * Register the heading-level field before ACF Composer boots its composers.
     *
     * @return void
     */
    protected function registerDocumentSettings(): void
    {
        if (! class_exists(AcfComposer::class) || ! $this->app->bound('AcfComposer')) {
            return;
        }

        $this->app->make('AcfComposer')->register(
            DocumentSettings::class,
            $this->app->getNamespace(),
        );
    }
}
