<?php

namespace App\Providers;

use App\Console\Commands\IntegrationMakeCommand;
use Symfony\Component\Finder\Finder;
use Illuminate\Support\ServiceProvider;

class IntegrationsServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     *
     * @return void
     */
    public function register()
    {
        $integrationsPath = app_path('Integrations');
        
        if (!is_dir($integrationsPath)) {
            return;
        }

        $directoryFinder = new Finder();
        $directoryFinder->directories()->in($integrationsPath)->depth(0);

        foreach ($directoryFinder as $integrationDir) {
            $integrationName = $integrationDir->getFilename();
            $initPath = $integrationDir->getPathname() . DIRECTORY_SEPARATOR . 'Init.php';
            
            if (!file_exists($initPath)) {
                continue;
            }

            $namespace = $this->app->getNamespace();
            $className = $namespace . 'Integrations\\' . $integrationName . '\\Init';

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
                IntegrationMakeCommand::class,
            ]);
        }
    }
}

