<?php

namespace App\Integrations\AdvancedCustomFields\Console\Commands;

use Log1x\AcfComposer\Console\FieldMakeCommand as BaseFieldMakeCommand;

class FieldMakeCommand extends BaseFieldMakeCommand
{
    /**
     * Get the default namespace for the class.
     *
     * @param  string  $rootNamespace
     * @return string
     */
    protected function getDefaultNamespace($rootNamespace)
    {
        return $rootNamespace.'\\Integrations\\AdvancedCustomFields\\Fields';
    }
}

