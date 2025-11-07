<?php

namespace App\Integrations\AdvancedCustomFields\Console\Commands;

use Log1x\AcfComposer\Console\OptionsMakeCommand as BaseOptionsMakeCommand;

class OptionsMakeCommand extends BaseOptionsMakeCommand
{
    /**
     * Get the default namespace for the class.
     *
     * @param  string  $rootNamespace
     * @return string
     */
    protected function getDefaultNamespace($rootNamespace)
    {
        return $rootNamespace.'\\Integrations\\AdvancedCustomFields\\Options';
    }
}

