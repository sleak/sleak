<?php

namespace App\Integrations\AdvancedCustomFields\Fields\Settings;

use Log1x\AcfComposer\Field;
use Log1x\AcfComposer\Builder;

class DocumentSettings extends Field
{
    /**
     * The field group.
     *
     * @return array
     */
    public function fields()
    {
        $documentSettings = Builder::make('document_settings', ['position' => 'side']);

        $documentSettings
            ->setLocation('post_type', '==', 'page')
                ->and('post_template', '==', 'template-document.blade.php');

        $documentSettings
            ->addSelect('template_document_heading_level')
                ->setLabel(__('Heading level for table of contents', 'sleak'))
                ->setInstructions(__('Select the heading level that will be used for the table of contents. Default is H3.', 'sleak'))  
                ->setChoices([
                    'h2' => 'H2',
                    'h3' => 'H3',
                    'h4' => 'H4',
                    'h5' => 'H5',
                    'h6' => 'H6',
                ])
                ->setDefaultValue('h3');

        $fields = $documentSettings->build();

        return $fields;
    }
}