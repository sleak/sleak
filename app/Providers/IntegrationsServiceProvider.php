<?php

namespace App\Providers;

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
            $providersPath = $integrationDir->getPathname() . DIRECTORY_SEPARATOR . 'Providers';
            
            if (!is_dir($providersPath)) {
                continue;
            }

            $fileFinder = new Finder();
            $fileFinder->files()->in($providersPath)->name('*ServiceProvider.php');

            foreach ($fileFinder as $serviceProviderFile) {
                $fileName = $serviceProviderFile->getFilenameWithoutExtension();
                
                $namespace = $this->app->getNamespace();
                $className = $namespace . 'Integrations\\' . $integrationName . '\\Providers\\' . $fileName;

                if (class_exists($className)) {
                    $reflection = new \ReflectionClass($className);
                    
                    if ($reflection->isSubclassOf(ServiceProvider::class)) {
                        $this->app->register($className);
                    }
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
        //
    }
}

