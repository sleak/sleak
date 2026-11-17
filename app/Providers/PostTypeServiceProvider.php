<?php

namespace App\Providers;

use App\Abstracts\BasePostType;
use App\Console\Commands\PostTypeMakeCommand;
use Illuminate\Support\ServiceProvider;
use Symfony\Component\Finder\Finder;

class PostTypeServiceProvider extends ServiceProvider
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
        // Auto-load post type registration classes
        $this->autoloadPostTypes();

        // Register console commands
        if ($this->app->runningInConsole()) {
            $this->commands([
                PostTypeMakeCommand::class,
            ]);
        }
    }

    /**
     * Auto-load post type registration classes
     */
    protected function autoloadPostTypes(): void
    {
        $postTypesPath = app_path('PostTypes');

        if (! is_dir($postTypesPath)) {
            return;
        }

        $namespace = $this->app->getNamespace();
        $finder = new Finder;
        $finder->files()->in($postTypesPath)->depth(0)->name('*.php');

        foreach ($finder as $postTypeFile) {
            $className = $namespace.'PostTypes\\'.$postTypeFile->getBasename('.php');

            if (! class_exists($className)) {
                continue;
            }

            $reflection = new \ReflectionClass($className);

            // Instantiate post type classes that extend the abstract PostType
            if ($reflection->isSubclassOf(BasePostType::class) && ! $reflection->isAbstract()) {
                $this->app->make($className);
            }
        }
    }
}
