<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Symfony\Component\Finder\Finder;

class LegacyScanCommand extends Command
{
    protected $signature = 'sleak:legacy {--emit-json : Emit findings as JSON}';

    protected $description = 'Scan the theme for remaining BaseComponent / app/Dsl markers';

    /**
     * Marker string => recommended replacement (from docs/migrating-from-dsl.md).
     *
     * @var array<string, string>
     */
    protected array $markers = [
        'Abstracts\\BaseComponent' => 'extends Sleak\\Parity\\View\\Component',
        'App\\Dsl' => 'Sleak\\Parity\\Component / Sleak\\Parity\\Node',
        'use Parity\\' => 'use Sleak\\Parity\\',
        'adamalexandersson/parity' => 'sleak/parity',
        'App\\Abstracts\\BasePostModel' => 'Sleak\\Query\\PostEntity',
        'App\\Abstracts\\BaseTaxonomyModel' => 'Sleak\\Query\\TermEntity',
        'App\\Abstracts\\BasePostType' => 'Sleak\\Query\\Registration\\PostType',
        'App\\Abstracts\\BaseTaxonomy' => 'Sleak\\Query\\Registration\\Taxonomy',
        'App\\Utilities\\PostQuery' => 'Sleak\\Query\\PostQuery',
        'App\\Utilities\\PostFactory' => 'Sleak\\Query\\PostFactory',
        'App\\Utilities\\TaxonomyFactory' => 'Sleak\\Query\\TermFactory',
        'App\\Attributes\\Model' => 'Sleak\\Query\\Attributes\\Entity',
        'sage-native-block:create' => 'make:block',
        'sleak/blocks/allowed' => 'sleak/gutenberg/allowed',
        'toConfigArray(' => '->toSchema()',
        'Element::' => 'Node::make(...)',
        '->baseClasses(' => '->classes(',
        '->variant(' => '->match(...)->case(...)->classes(...)->end()',
        '->matrix(' => '->match(...)->case(...)->end()',
        '->mapAttribute(' => '->attr(...)->from(...)->cast(...)->end()',
        '->propSlot(' => "->slot('name')",
        '->meta(' => 'Component::make(..., tag: ...) / ->slot()',
        'window.componentConfig' => 'window.parity.config',
        '@dsl/components' => '@parity/components',
        'sleak/component_configs' => 'Parity auto-discovery',
        'dsl.component-structure' => 'Parity shell_view / structure',
        'config.attributes?.' => 'Parity schema matches via window.parity.SchemaRenderer',
        'config.base ||' => 'Parity schema classRules via window.parity.SchemaRenderer',
        "pill: value ? 'true' : 'false'" => "pill: Boolean(value) with block.json type boolean",
        "iconPill: value ? 'true' : 'false'" => "iconPill: Boolean(value) with block.json type boolean",
        'Icon as DslIcon' => 'Icon from @parity/components',
        'App\\Utilities\\AttributeFactory' => 'Sleak\\Support\\AttributeFactory',
        'App\\Utilities\\InlineStyleFactory' => 'Sleak\\Support\\InlineStyleFactory',
        'App\\Utilities\\ClassFactory' => 'Sleak\\Support\\ClassFactory',
        'App\\Utilities\\Slug' => 'Sleak\\Support\\Slug',
        'App\\Utilities\\General' => 'Sleak\\Support\\General',
        'App\\Utilities\\Color' => 'Sleak\\Support\\Color',
    ];

    /**
     * Relative roots scanned under the theme.
     *
     * @var list<string>
     */
    protected array $roots = [
        'app',
        'config',
        'resources/js',
        'resources/views',
    ];

    public function handle(): int
    {
        $findings = $this->scan();

        if ($this->option('emit-json')) {
            $this->line(json_encode([
                'findings' => $findings,
                'count' => count($findings),
                'guide' => 'docs/migrating-from-dsl.md',
            ], JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES));

            return count($findings) === 0 ? self::SUCCESS : self::FAILURE;
        }

        if ($findings === []) {
            $this->components->info('No BaseComponent / app/Dsl markers found.');

            return self::SUCCESS;
        }

        $byFile = [];
        foreach ($findings as $finding) {
            $byFile[$finding['file']][] = $finding;
        }

        foreach ($byFile as $file => $fileFindings) {
            $this->newLine();
            $this->components->warn($file);

            foreach ($fileFindings as $finding) {
                $this->line(sprintf(
                    '  L%d  %s → %s',
                    $finding['line'],
                    $finding['marker'],
                    $finding['replacement']
                ));
            }
        }

        $this->newLine();
        $this->components->error(sprintf(
            'Found %d marker(s) in %d file(s). See docs/migrating-from-dsl.md',
            count($findings),
            count($byFile)
        ));

        return self::FAILURE;
    }

    /**
     * @return list<array{file: string, line: int, marker: string, replacement: string}>
     */
    protected function scan(): array
    {
        $findings = [];
        $themeRoot = $this->themeRoot();

        foreach ($this->roots as $relative) {
            $absolute = $themeRoot.DIRECTORY_SEPARATOR.str_replace('/', DIRECTORY_SEPARATOR, $relative);

            if (! is_dir($absolute)) {
                continue;
            }

            $finder = (new Finder)
                ->files()
                ->in($absolute)
                ->name('/\.(php|js|jsx|ts|tsx|blade\.php)$/')
                ->ignoreDotFiles(true);

            foreach ($finder as $file) {
                $contents = $file->getContents();
                $relativePath = $this->relativePath($themeRoot, $file->getPathname());

                if ($this->shouldSkip($relativePath)) {
                    continue;
                }

                if (
                    $relative === 'config'
                    && (
                        str_ends_with($relativePath, 'config/components/common.php')
                        || str_contains($relativePath, 'config/components/common/')
                    )
                ) {
                    $findings[] = [
                        'file' => $relativePath,
                        'line' => 1,
                        'marker' => 'config/components/common',
                        'replacement' => 'config/parity/presets/',
                    ];
                }

                $lines = preg_split("/\r\n|\n|\r/", $contents) ?: [];

                foreach ($lines as $index => $line) {
                    foreach ($this->markers as $marker => $replacement) {
                        if (! str_contains($line, $marker)) {
                            continue;
                        }

                        $findings[] = [
                            'file' => $relativePath,
                            'line' => $index + 1,
                            'marker' => $marker,
                            'replacement' => $replacement,
                        ];
                    }
                }
            }
        }

        usort($findings, function (array $a, array $b): int {
            return [$a['file'], $a['line'], $a['marker']] <=> [$b['file'], $b['line'], $b['marker']];
        });

        return $findings;
    }

    protected function shouldSkip(string $relativePath): bool
    {
        $normalized = str_replace('\\', '/', $relativePath);

        return $normalized === 'app/Console/Commands/LegacyScanCommand.php'
            || str_starts_with($normalized, 'docs/');
    }

    protected function themeRoot(): string
    {
        if (function_exists('get_theme_file_path')) {
            return rtrim(get_theme_file_path(), '/\\');
        }

        return base_path();
    }

    protected function relativePath(string $root, string $absolute): string
    {
        $root = rtrim(str_replace('\\', '/', $root), '/').'/';
        $absolute = str_replace('\\', '/', $absolute);

        if (str_starts_with($absolute, $root)) {
            return substr($absolute, strlen($root));
        }

        return $absolute;
    }
}
