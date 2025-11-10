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
                    '2xl' => __('2XL large', 'sleak'),
                    '3xl' => __('3XL large', 'sleak'),
                    '4xl' => __('4XL large', 'sleak'),
                    '5xl' => __('5XL large', 'sleak'),
                    '6xl' => __('6XL large', 'sleak'),
                    '7xl' => __('7XL large', 'sleak'),
                    '8xl' => __('8XL large', 'sleak'),
                ])

            ->addTrueFalse('hide_page_header')
                ->setLabel(__('Hide page header', 'sleak'))
                ->setInstructions(__('Check to hide page header with title and breadcrumbs', 'sleak'))
                ->setDefaultValue(false);

        $fields = $pageSettings->build();

        return $fields;
    }
}
