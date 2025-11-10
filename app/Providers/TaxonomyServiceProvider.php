<?php

namespace App\Providers;

use App\Abstracts\BaseTaxonomy;
use App\Console\Commands\TaxonomyMakeCommand;
use Illuminate\Support\ServiceProvider;
use Symfony\Component\Finder\Finder;

class TaxonomyServiceProvider extends ServiceProvider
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
        // Auto-load taxonomy registration classes
        $this->autoloadTaxonomies();

        // Register console commands
        if ($this->app->runningInConsole()) {
            $this->commands([
                TaxonomyMakeCommand::class,
            ]);
        }
    }

    /**
     * Auto-load taxonomy registration classes
     *
     * @return void
     */
    protected function autoloadTaxonomies(): void
    {
        $taxonomiesPath = app_path('Taxonomies');

        if (!is_dir($taxonomiesPath)) {
            return;
        }

        $namespace = $this->app->getNamespace();
        $finder = new Finder();
        $finder->directories()->in($taxonomiesPath)->depth(0);

        foreach ($finder as $taxonomyDir) {
            $taxonomyName = $taxonomyDir->getFilename();
            $taxonomyFile = $taxonomyDir->getPathname() . DIRECTORY_SEPARATOR . 'Taxonomy.php';

            if (!file_exists($taxonomyFile)) {
                continue;
            }

            // Build class name based on PSR-4: filename matches class name
            $className = $namespace . 'Taxonomies\\' . $taxonomyName . '\\Taxonomy';

            if (!class_exists($className)) {
                continue;
            }

            $reflection = new \ReflectionClass($className);

            // Instantiate taxonomy classes that extend the abstract Taxonomy
            if ($reflection->isSubclassOf(BaseTaxonomy::class) && !$reflection->isAbstract()) {
                $this->app->make($className);
            }
        }
    }
}

