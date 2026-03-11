<?php

namespace App\Integrations\AdvancedCustomFields\Fields\Menus;

use Log1x\AcfComposer\Field;
use Log1x\AcfComposer\Builder;

class PrimaryMenu extends Field
{
    /**
     * The field group.
     *
     * @return array
     */
    public function fields()
    {
        $primaryMenu = Builder::make('primary_navigation');

        $primaryMenu
            ->setLocation('nav_menu_item', '==', 'location/primary_navigation')
                ->or('nav_menu_item', '==', 'location/mobile_navigation');

        $primaryMenu
            ->addField('nav_item_icon', 'icon-picker')
                ->setLabel(__('Icon', 'sleak'))
                ->setInstructions(__('Select icon to display before menu item', 'sleak'))
                ->conditional('label', '!=', '1')
                ->setConfig('save_format', 'class')

            ->addField('nav_item_color', 'theme-color-picker')
                ->setLabel(__('Color', 'sleak'))
                ->setInstructions(__('Select color to be connected to the menu item', 'sleak'))
                ->setConfig('return_format', 'slug')
                ->setConfig('allowed_variants', ['200'])
                ->setConfig('default_value', 'default')
                ->setConfig('color_mapping', [
                    'primary' => 'primary-200',
                    'secondary' => 'secondary-200',
                    'green' => 'green-200',
                    'red' => 'red-200',
                    'orange' => 'orange-200',
                    'blue' => 'blue-200',
                    'default' => 'gray-200',
                ]);

        $fields = $primaryMenu->build();

        return $fields;
    }
}
