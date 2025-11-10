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
     *
     * @return void
     */
    protected function autoloadPostTypes(): void
    {
        $postTypesPath = app_path('PostTypes');

        if (!is_dir($postTypesPath)) {
            return;
        }

        $namespace = $this->app->getNamespace();
        $finder = new Finder();
        $finder->directories()->in($postTypesPath)->depth(0);

        foreach ($finder as $postTypeDir) {
            $postTypeName = $postTypeDir->getFilename();
            $postTypeFile = $postTypeDir->getPathname() . DIRECTORY_SEPARATOR . 'PostType.php';

            if (!file_exists($postTypeFile)) {
                continue;
            }

            // Build class name based on PSR-4: filename matches class name
            $className = $namespace . 'PostTypes\\' . $postTypeName . '\\PostType';

            if (!class_exists($className)) {
                continue;
            }

            $reflection = new \ReflectionClass($className);

            // Instantiate post type classes that extend the abstract PostType
            if ($reflection->isSubclassOf(BasePostType::class) && !$reflection->isAbstract()) {
                $this->app->make($className);
            }
        }
    }
}

