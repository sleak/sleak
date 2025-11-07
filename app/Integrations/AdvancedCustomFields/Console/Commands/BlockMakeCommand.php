<?php

namespace App\Integrations\AdvancedCustomFields\Console\Commands;

use Log1x\AcfComposer\Console\BlockMakeCommand as BaseBlockMakeCommand;

class BlockMakeCommand extends BaseBlockMakeCommand
{
    /**
     * Get the default namespace for the class.
     *
     * @param  string  $rootNamespace
     * @return string
     */
    protected function getDefaultNamespace($rootNamespace)
    {
        return $rootNamespace.'\\Integrations\\AdvancedCustomFields\\Blocks';
    }
}

