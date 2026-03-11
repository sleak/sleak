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
            ->addSelect('header_type')
                ->setLabel(__('Header Type', 'sleak'))
                ->setInstructions(__('Select header type for the page', 'sleak'))
                ->setDefaultValue('solid')
                ->setChoices([
                    'solid' => __('Solid', 'sleak'),
                    'transparent' => __('Transparent', 'sleak'),
                ])

            ->addSelect('header_theme')
                ->setLabel(__('Header Theme', 'sleak'))
                ->setInstructions(__('Select header theme for the page', 'sleak'))
                ->setDefaultValue('default')
                ->setChoices([
                    'default' => __('Default', 'sleak'),
                    'dark' => __('Dark', 'sleak'),
                ])

            ->addField('header_color', 'theme-color-picker')
                ->setLabel(__('Header Color', 'sleak'))
                ->setInstructions(__('Select header color for the page', 'sleak'))
                ->setConfig('return_format', 'slug')
                ->setConfig('allowed_variants', ['500'])
                ->setConfig('allow_null', true)
                ->setConfig('color_mapping', [
                    'primary' => 'primary-500',
                    'secondary' => 'secondary-500',
                    'green' => 'green-500',
                    'red' => 'red-500',
                    'orange' => 'orange-500',
                    'blue' => 'blue-500',
                    'default' => 'gray-500',
                ])
                ->conditional('header_type', '==', 'solid')
            
            ->addSelect('content_width')
                ->setLabel(__('Content Width', 'sleak'))
                ->setInstructions(__('Select content width for the page', 'sleak'))
                ->setDefaultValue('full')
                ->setChoices([
                    '2xl' => __('Extra small', 'sleak'),
                    '3xl' => __('Small', 'sleak'),
                    '4xl' => __('Medium (Standard)', 'sleak'),
                    '5xl' => __('Large', 'sleak'),
                    'full' => __('Full width', 'sleak'),
                ])

            ->addTrueFalse('hide_page_header')
                ->setLabel(__('Hide page header', 'sleak'))
                ->setInstructions(__('Check to hide page header with title and breadcrumbs', 'sleak'))
                ->setDefaultValue(false)

            ->addSelect('page_header_layout')
                ->setLabel(__('Page header layout', 'sleak'))
                ->setInstructions(__('Select page header layout for the page', 'sleak'))
                ->setDefaultValue('default')
                ->setChoices([
                    'none' => __('None', 'sleak'),
                    'default' => __('Default', 'sleak'),
                    'right-image' => __('Right image', 'sleak'),
                ])
                ->conditional('hide_page_header', '==', false);

        $fields = $pageSettings->build();

        return $fields;
    }
}
