<?php

namespace App\Integrations\AdvancedCustomFields\Fields\Settings;

use Log1x\AcfComposer\Builder;
use Log1x\AcfComposer\Field;

class PanelSettings extends Field
{
    /**
     * The field group.
     *
     * @return array
     */
    public function fields(): array
    {
        $panelSettings = Builder::make('panel_settings', [
            'title' => __('Panel', 'sleak'),
            'position' => 'side',
            'show_in_rest' => 1,
        ]);

        $panelSettings
            ->setLocation('post_type', '==', 'panel');

        $panelSettings
            ->addSelect('presentation')
                ->setLabel(__('Presentation', 'sleak'))
                ->setDefaultValue('dialog')
                ->setChoices([
                    'dialog' => __('Dialog', 'sleak'),
                    'drawer' => __('Drawer', 'sleak'),
                ])

            ->addSelect('size')
                ->setLabel(__('Size', 'sleak'))
                ->setDefaultValue('lg')
                ->setChoices([
                    'lg' => __('Small', 'sleak'),
                    'xl' => __('Default', 'sleak'),
                    'xxl' => __('Large', 'sleak'),
                ])

            ->addSelect('position')
                ->setLabel(__('Position', 'sleak'))
                ->setDefaultValue('end')
                ->setChoices([
                    'start' => __('Start', 'sleak'),
                    'end' => __('End', 'sleak'),
                    'top' => __('Top', 'sleak'),
                    'bottom' => __('Bottom', 'sleak'),
                ])
                ->conditional('presentation', '==', 'drawer');

        return $panelSettings->build();
    }
}
