<?php

namespace App\Console\Commands;

use Illuminate\Support\Str;
use Roots\Acorn\Console\Commands\GeneratorCommand;

class IntegrationMakeCommand extends GeneratorCommand
{
    /**
     * The console command signature.
     *
     * @var string
     */
    protected $signature = 'make:integration {name : The name of the integration}
                            {--force : Overwrite any existing files}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Create a new integration with an Init class.';

    /**
     * The type of class being generated.
     *
     * @var string
     */
    protected $type = 'Integration';

    /**
     * Execute the console command.
     *
     * @return mixed
     */
    public function handle()
    {
        $input = $this->getNameInput();
        $integrationName = Str::studly($input);
        
        $namespace = $this->app->getNamespace();
        $qualifiedName = $namespace . 'Integrations\\' . $integrationName . '\\Init';

        // Create Init class
        $this->createInitClass($qualifiedName, $integrationName);

        $this->info("Integration '{$integrationName}' created successfully!");
        $this->line("  Init: app/Integrations/{$integrationName}/Init.php");
    }

    /**
     * Create the Init class
     *
     * @param string $qualifiedName
     * @param string $integrationName
     * @return void
     */
    protected function createInitClass($qualifiedName, $integrationName)
    {
        $path = $this->getInitPath($integrationName);

        if (!$this->option('force') && $this->files->exists($path)) {
            $this->error("Init class already exists at {$path}");
            return;
        }

        $this->makeDirectory($path);

        $stub = $this->files->get($this->getInitStub());
        $this->replaceNamespace($stub, $qualifiedName);
        $this->replaceClass($stub, 'Init');

        $this->files->put($path, $this->sortImports($stub));
    }

    /**
     * Get the Init class path
     *
     * @param string $integrationName
     * @return string
     */
    protected function getInitPath($integrationName)
    {
        return app_path('Integrations/' . $integrationName . '/Init.php');
    }

    /**
     * Get the stub file for Init
     *
     * @return string
     */
    protected function getInitStub()
    {
        return $this->resolveStub('integration/init');
    }

    /**
     * Get the resolved stub file path
     *
     * @param string $name
     * @return string
     */
    protected function resolveStub($name)
    {
        $path = '/' . $name . '.stub';

        return $this->files->exists($stubsPath = base_path('stubs') . $path)
            ? $stubsPath
            : dirname(__DIR__, 3) . '/stubs' . $path;
    }

    /**
     * Get the default namespace for the class.
     *
     * @param  string  $rootNamespace
     * @return string
     */
    protected function getDefaultNamespace($rootNamespace)
    {
        return $rootNamespace . '\\Integrations';
    }

    /**
     * Get the stub file for the generator.
     *
     * @return string
     */
    protected function getStub()
    {
        // Not used, but required by parent
        return '';
    }
}

