<?php

namespace App\Console\Commands;

use Illuminate\Support\Str;
use Roots\Acorn\Console\Commands\GeneratorCommand;

class TaxonomyMakeCommand extends GeneratorCommand
{
    /**
     * The console command signature.
     *
     * @var string
     */
    protected $signature = 'make:taxonomy {name : The name of the taxonomy}
                            {--force : Overwrite any existing files}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Create a new taxonomy registration class.';

    /**
     * The type of class being generated.
     *
     * @var string
     */
    protected $type = 'Taxonomy';

    /**
     * Execute the console command.
     *
     * @return mixed
     */
    public function handle()
    {
        $input = $this->getNameInput();
        $singularName = Str::singular(Str::studly($input));
        $pluralName = Str::plural(Str::studly($input));
        $taxonomySlug = Str::kebab($singularName);
        
        // Ask for object types (post types)
        $objectTypes = $this->askForObjectTypes();
        
        // Ask if hierarchical (like categories) or flat (like tags)
        $hierarchical = $this->confirm('Is this taxonomy hierarchical? (like categories)', false);
        
        // Ask for other options
        $public = $this->confirm('Should this taxonomy be public?', true);
        $showUi = $this->confirm('Show in admin UI?', true);
        $showInRest = $this->confirm('Show in REST API?', true);
        $rewrite = $this->confirm('Enable rewrite rules?', true);
        $queryVar = $this->confirm('Enable query var?', true);
        
        // Namespace should be plural (e.g., App\Taxonomies\Categories)
        $namespace = $this->rootNamespace() . 'Taxonomies\\' . $pluralName;
        $taxonomyQualifiedName = $namespace . '\\Taxonomy';

        // Create Taxonomy class
        $this->createTaxonomyClass(
            $taxonomyQualifiedName,
            $singularName,
            $pluralName,
            $taxonomySlug,
            $objectTypes,
            $hierarchical,
            $public,
            $showUi,
            $showInRest,
            $rewrite,
            $queryVar
        );

        $this->info("Taxonomy '{$singularName}' created successfully!");
        $this->line("  Taxonomy: app/Taxonomies/{$pluralName}/Taxonomy.php");
    }

    /**
     * Ask for object types (post types) this taxonomy applies to
     *
     * @return array
     */
    protected function askForObjectTypes()
    {
        $this->info('Which post types should this taxonomy apply to?');
        $this->line('  (Enter comma-separated list, e.g., "post,page" or just "post")');
        
        $input = $this->ask('Post types', 'post');
        
        // Split by comma and trim each value
        $types = array_map('trim', explode(',', $input));
        
        // Format as PHP array string
        return $types;
    }

    /**
     * Create the Taxonomy class
     *
     * @param string $qualifiedName
     * @param string $singularName
     * @param string $pluralName
     * @param string $taxonomySlug
     * @param array $objectTypes
     * @param bool $hierarchical
     * @param bool $public
     * @param bool $showUi
     * @param bool $showInRest
     * @param bool $rewrite
     * @param bool $queryVar
     * @return void
     */
    protected function createTaxonomyClass(
        $qualifiedName,
        $singularName,
        $pluralName,
        $taxonomySlug,
        $objectTypes,
        $hierarchical,
        $public,
        $showUi,
        $showInRest,
        $rewrite,
        $queryVar
    ) {
        $path = $this->getTaxonomyPath($pluralName);

        if (!$this->option('force') && $this->files->exists($path)) {
            $this->error("Taxonomy already exists at {$path}");
            return;
        }

        $this->makeDirectory($path);

        $stub = $this->files->get($this->getTaxonomyStub());
        $this->replaceNamespace($stub, $qualifiedName);
        // Replace the class name first (DummyTaxonomyNameTaxonomy -> Taxonomy) before other replacements
        $stub = str_replace('DummyTaxonomyNameTaxonomy', 'Taxonomy', $stub);
        $stub = $this->replaceTaxonomyDetails(
            $stub,
            $singularName,
            $pluralName,
            $taxonomySlug,
            $objectTypes,
            $hierarchical,
            $public,
            $showUi,
            $showInRest,
            $rewrite,
            $queryVar
        );

        $this->files->put($path, $this->sortImports($stub));
    }

    /**
     * Replace taxonomy details in stub
     *
     * @param string $stub
     * @param string $singularName
     * @param string $pluralName
     * @param string $taxonomySlug
     * @param array $objectTypes
     * @param bool $hierarchical
     * @param bool $public
     * @param bool $showUi
     * @param bool $showInRest
     * @param bool $rewrite
     * @param bool $queryVar
     * @return string
     */
    protected function replaceTaxonomyDetails(
        $stub,
        $singularName,
        $pluralName,
        $taxonomySlug,
        $objectTypes,
        $hierarchical,
        $public,
        $showUi,
        $showInRest,
        $rewrite,
        $queryVar
    ) {
        // Calculate titles - use the name directly (not slug-based) for titles
        $singularTitle = $singularName; // e.g., "Category"
        $pluralTitle = $pluralName; // e.g., "Categories"

        // Format object types as PHP array
        $objectTypesString = "['" . implode("', '", $objectTypes) . "']";

        // Replace in order: longest placeholders first to avoid partial replacements
        $replacements = [
            'DummyTaxonomyPluralTitle' => $pluralTitle,
            'DummyTaxonomyPluralSlug' => Str::plural($taxonomySlug),
            'DummyTaxonomyPlural' => $pluralName,
            'DummyTaxonomyTitle' => $singularTitle,
            'DummyTaxonomyName' => $singularName,
            'DummyTaxonomySlug' => $taxonomySlug,
            'DummyObjectType' => $objectTypesString,
            'DummyHierarchical' => $hierarchical ? 'true' : 'false',
            'DummyPublic' => $public ? 'true' : 'false',
            'DummyShowUi' => $showUi ? 'true' : 'false',
            'DummyShowInRest' => $showInRest ? 'true' : 'false',
            'DummyRewrite' => $rewrite ? 'true' : 'false',
            'DummyQueryVar' => $queryVar ? 'true' : 'false',
        ];

        foreach ($replacements as $search => $replace) {
            $stub = str_replace($search, $replace, $stub);
        }

        return $stub;
    }

    /**
     * Get the Taxonomy class path
     *
     * @param string $pluralName
     * @return string
     */
    protected function getTaxonomyPath($pluralName)
    {
        return app_path('Taxonomies/' . $pluralName . '/Taxonomy.php');
    }

    /**
     * Get the stub file for Taxonomy
     *
     * @return string
     */
    protected function getTaxonomyStub()
    {
        return $this->resolveStub('taxonomy/taxonomy');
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
        return $rootNamespace . '\\Taxonomies';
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

