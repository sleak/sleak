<?php

namespace App\Integrations\AdvancedCustomFields\Console\Commands;

use Log1x\AcfComposer\Console\PartialMakeCommand as BasePartialMakeCommand;

class PartialMakeCommand extends BasePartialMakeCommand
{
    /**
     * Get the default namespace for the class.
     *
     * @param  string  $rootNamespace
     * @return string
     */
    protected function getDefaultNamespace($rootNamespace)
    {
        return $rootNamespace.'\\Integrations\\AdvancedCustomFields\\Fields\\Partials';
    }
}

