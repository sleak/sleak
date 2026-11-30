<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Filesystem\Filesystem;
use Illuminate\Support\Str;

/**
 * Scaffold a Blade component in its own folder:
 *
 *   app/View/Components/{Category}/{Name}/{Name}.php
 *   app/View/Components/{Category}/{Name}/{tag}.blade.php
 *   app/View/Components/{Category}/{Name}/{tag}.js   (--script)
 *
 * Parity components use `parity:make` instead.
 */
class ViewComponentMakeCommand extends Command
{
    protected $signature = 'make:view-component
                            {name : Category and class name, e.g. Ui/Badge}
                            {--script : Add an Alpine component next to the view}
                            {--force : Overwrite existing files}';

    protected $description = 'Create a Blade component in its own folder.';

    public function __construct(protected Filesystem $files)
    {
        parent::__construct();
    }

    public function handle(): int
    {
        $parts = array_values(array_filter(
            preg_split('#[/\\\\.]#', trim((string) $this->argument('name'))) ?: [],
            fn (string $part) => $part !== '',
        ));

        if (count($parts) < 2) {
            $this->components->error('Give a category and a class name, e.g. make:view-component Ui/Badge.');

            return self::FAILURE;
        }

        $parts = array_map(fn (string $part) => Str::studly($part), $parts);
        $class = array_pop($parts);
        $segments = [...$parts, $class];

        $tag = Str::kebab($class);
        $alpine = Str::camel($class);
        $directory = app_path('View/Components/'.implode('/', $segments));
        $namespace = $this->laravel->getNamespace().'View\\Components\\'.implode('\\', $segments);
        $withScript = (bool) $this->option('script');

        $files = [
            "{$directory}/{$class}.php" => 'class',
            "{$directory}/{$tag}.blade.php" => $withScript ? 'view-script' : 'view',
        ];

        if ($withScript) {
            $files["{$directory}/{$tag}.js"] = 'script';
        }

        if (! $this->option('force')) {
            foreach (array_keys($files) as $path) {
                if ($this->files->exists($path)) {
                    $this->components->error("File already exists: {$this->relative($path)}");

                    return self::FAILURE;
                }
            }
        }

        $this->files->ensureDirectoryExists($directory);

        $replacements = [
            '{{ namespace }}' => $namespace,
            '{{ class }}' => $class,
            '{{ tag }}' => $tag,
            '{{ alpine }}' => $alpine,
        ];

        foreach ($files as $path => $stub) {
            $this->files->put($path, strtr($this->files->get($this->stubPath($stub)), $replacements));
        }

        $prefix = Str::kebab(implode('.', array_map(fn ($part) => Str::kebab($part), $parts)));

        $this->components->info("Component created: <x-{$prefix}.{$tag}>");
        $this->components->bulletList(array_map(fn ($path) => $this->relative($path), array_keys($files)));

        return self::SUCCESS;
    }

    protected function stubPath(string $name): string
    {
        $path = "/component/{$name}.stub";

        return $this->files->exists($custom = base_path('stubs').$path)
            ? $custom
            : dirname(__DIR__, 3).'/stubs'.$path;
    }

    protected function relative(string $path): string
    {
        return ltrim(Str::after($path, base_path()), '/');
    }
}
