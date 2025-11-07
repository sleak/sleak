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
            ->setLocation('nav_menu_item', '==', 'location/primary_navigation');

        $primaryMenu
            ->addGroup('nav_item_settings')
                ->setLabel(__('Settings', 'sleak'))

                ->addTrueFalse('label')
                    ->setLabel(__('Use as heading', 'sleak'))
                    ->setInstructions(__('Check to make menu item a heading / divider', 'sleak'))
                    
                ->addSelect('size')
                    ->setLabel(__('Size', 'sleak'))
                    ->setInstructions(__('Select size of menu item', 'sleak'))
                    ->setChoices([
                        'normal' => __('Normal', 'sleak'),
                        'lg' => __('Large', 'sleak'),
                    ])
                    ->conditional('label', '!=', '1')

                ->addField('icon', 'icon-picker')
                    ->setLabel(__('Icon', 'sleak'))
                    ->setInstructions(__('Select icon to display before menu item', 'sleak'))
                    ->conditional('label', '!=', '1')
                    ->setConfig('save_format', 'class');

        $fields = $primaryMenu->build();

        return $fields;
    }
}
