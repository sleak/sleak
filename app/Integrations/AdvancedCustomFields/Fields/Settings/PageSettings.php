<?php

namespace App\Integrations\AdvancedCustomFields\Fields\Settings;

use Log1x\AcfComposer\Field;
use Log1x\AcfComposer\Builder;

class PageSettings extends Field
{
    /**
     * The field group.
     *
     * @return array
     */
    public function fields()
    {
        $pageSettings = Builder::make('page_settings', ['position' => 'side']);

        $pageSettings
            ->setLocation('post_type', '==', 'page');

        $pageSettings
            ->addSelect('content_width')
                ->setLabel(__('Content Width', 'sleak'))
                ->setInstructions(__('Select content width for the page', 'sleak'))
                ->setDefaultValue('xl')
                ->setChoices([
                    'xs' => __('Extra small', 'sleak'),
                    'sm' => __('Small', 'sleak'),
                    'md' => __('Medium', 'sleak'),
                    'lg' => __('Large', 'sleak'),
                    'xl' => __('Extra large (Standard)', 'sleak'),
                    'xxl' => __('Extra extra large', 'sleak'),
                ])

            ->addTrueFalse('hide_page_header')
                ->setLabel(__('Hide page header', 'sleak'))
                ->setInstructions(__('Check to hide page header with title and breadcrumbs', 'sleak'))
                ->setDefaultValue(false);

        $fields = $pageSettings->build();

        return $fields;
    }
}
