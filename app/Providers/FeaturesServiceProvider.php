<?php

namespace App\Providers;

use App\Console\Commands\FeatureMakeCommand;
use Symfony\Component\Finder\Finder;
use Illuminate\Support\ServiceProvider;

class FeaturesServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     *
     * @return void
     */
    public function register()
    {
        $featuresPath = app_path('Features');
        
        if (!is_dir($featuresPath)) {
            return;
        }

        $directoryFinder = new Finder();
        $directoryFinder->directories()->in($featuresPath)->depth(0);

        foreach ($directoryFinder as $featureDir) {
            $featureName = $featureDir->getFilename();
            $initPath = $featureDir->getPathname() . DIRECTORY_SEPARATOR . 'Init.php';
            
            if (!file_exists($initPath)) {
                continue;
            }

            $namespace = $this->app->getNamespace();
            $className = $namespace . 'Features\\' . $featureName . '\\Init';

            if (class_exists($className)) {
                $reflection = new \ReflectionClass($className);
                
                if ($reflection->isSubclassOf(ServiceProvider::class)) {
                    $this->app->register($className);
                }
            }
        }
    }

    /**
     * Bootstrap any application services.
     *
     * @return void
     */
    public function boot()
    {
        // Register console commands
        if ($this->app->runningInConsole()) {
            $this->commands([
                FeatureMakeCommand::class,
            ]);
        }
    }
}
