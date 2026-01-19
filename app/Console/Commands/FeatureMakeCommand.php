<?php

namespace App\Console\Commands;

use Illuminate\Support\Str;
use Roots\Acorn\Console\Commands\GeneratorCommand;

class FeatureMakeCommand extends GeneratorCommand
{
    /**
     * The console command signature.
     *
     * @var string
     */
    protected $signature = 'make:feature {name : The name of the feature}
                            {--force : Overwrite any existing files}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Create a new feature with an Init class.';

    /**
     * The type of class being generated.
     *
     * @var string
     */
    protected $type = 'Feature';

    /**
     * Execute the console command.
     *
     * @return mixed
     */
    public function handle()
    {
        $input = $this->getNameInput();
        $featureName = Str::studly($input);
        
        $namespace = $this->app->getNamespace();
        $qualifiedName = $namespace . 'Features\\' . $featureName . '\\Init';

        // Create Init class
        $this->createInitClass($qualifiedName, $featureName);

        $this->info("Feature '{$featureName}' created successfully!");
        $this->line("  Init: app/Features/{$featureName}/Init.php");
    }

    /**
     * Create the Init class
     *
     * @param string $qualifiedName
     * @param string $featureName
     * @return void
     */
    protected function createInitClass($qualifiedName, $featureName)
    {
        $path = $this->getInitPath($featureName);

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
     * @param string $featureName
     * @return string
     */
    protected function getInitPath($featureName)
    {
        return app_path('Features/' . $featureName . '/Init.php');
    }

    /**
     * Get the stub file for Init
     *
     * @return string
     */
    protected function getInitStub()
    {
        return $this->resolveStub('feature/init');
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
        return $rootNamespace . '\\Features';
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
