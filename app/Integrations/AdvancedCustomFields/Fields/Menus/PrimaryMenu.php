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
            ->setLocation('nav_menu_item', '==', 'location/mobile_navigation');

        $primaryMenu
            ->addGroup('nav_item_settings')
                ->setLabel(__('Settings', 'sleak'))
                
                ->addField('icon', 'icon-picker')
                    ->setLabel(__('Icon', 'sleak'))
                    ->setInstructions(__('Select icon to display before menu item', 'sleak'))
                    ->conditional('label', '!=', '1')
                    ->setConfig('save_format', 'class');

        $fields = $primaryMenu->build();

        return $fields;
    }
}
