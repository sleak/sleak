<?php

namespace App\Console\Commands;

use Imagewize\SageNativeBlockPackage\Console\SageNativeBlockCommand;
use Roots\Acorn\Filesystem\Filesystem as RootsFilesystem;

class NativeBlockMakeCommand extends SageNativeBlockCommand
{
    protected $signature = 'sage-native-block:create
                            {blockName? : The name of the block (e.g., "my-block" or "vendor/my-block")}
                            {--template= : Block template type (basic, innerblocks, two-column, statistics, cta)}
                            {--force : Skip all confirmation prompts}';

    /**
     * Rewrite block paths from `resources/js/blocks/` to `resources/js/gutenberg/blocks/`.
     */
    protected function resolvePath(RootsFilesystem $rootsFiles, string $relativePath = ''): string
    {
        $relativePath = preg_replace('#^resources/js/blocks/#', 'resources/js/gutenberg/blocks/', $relativePath);

        return parent::resolvePath($rootsFiles, $relativePath);
    }
}
