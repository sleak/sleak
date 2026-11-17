<?php

namespace App\Integrations\AdvancedCustomFields\Fields\Taxonomies;

use Log1x\AcfComposer\Builder;
use Log1x\AcfComposer\Field;

class TaxonomyFields extends Field
{
    /**
     * The field group.
     */
    public function fields(): array
    {

        $taxonomyFields = Builder::make('taxonomy_fields');

        $taxonomyFields
            ->setLocation('taxonomy', '==', 'category');

        $taxonomyFields
            ->addImage('taxonomy_image', [
                'return_format' => 'id',
                'preview_size' => 'thumbnail',
                'mime_types' => 'jpg,png',
            ])
                ->setLabel(__('Image', 'sleak'))

            ->addField('taxonomy_icon', 'icon-picker')
                ->setLabel(__('Icon', 'sleak'))
                ->setInstructions(__('Select icon to be connected to the category', 'sleak'))
                ->setConfig('save_format', 'class')

            ->addField('taxonomy_color', 'theme-color-picker')
                ->setLabel(__('Color', 'sleak'))
                ->setInstructions(__('Select color to be connected to the category', 'sleak'))
                ->setConfig('return_format', 'slug')
                ->setConfig('allowed_variants', ['500'])
                ->setConfig('allow_null', true)
                ->setConfig('color_mapping', [
                    'primary' => 'brand-primary',
                    'secondary' => 'brand-secondary',
                    'success' => 'brand-success',
                    'danger' => 'brand-error',
                    'warning' => 'brand-warning',
                    'info' => 'brand-info',
                    'default' => 'text-primary',
                ]);

        return $taxonomyFields->build();
    }
}
