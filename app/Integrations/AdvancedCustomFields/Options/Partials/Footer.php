<?php

namespace App\Integrations\AdvancedCustomFields\Options\Partials;

use Log1x\AcfComposer\Partial;
use StoutLogic\AcfBuilder\FieldsBuilder;

class Footer extends Partial
{
    /**
     * The partial field group.
     *
     * @return \StoutLogic\AcfBuilder\FieldsBuilder
     */
    public function fields()
    {
        $settings = new FieldsBuilder(__('Footer', 'sleak'));

        return $settings;
    }
}
