<?php

namespace App\View\Composers;

use Roots\Acorn\View\Composer;
use Log1x\Navi\Facades\Navi;
use App\Integrations\AdvancedCustomFields\Acf;

class Navigation extends Composer
{
    /**
     * List of views served by this composer.
     *
     * @var array
     */
    protected static $views = [
        'layouts.header',
    ];

    /**
     * Data to be passed to view before rendering.
     *
     * @return array
     */
    public function with()
    {
        return [
            'primaryNavigation' => $this->primaryNavigation('primary_navigation'),
            'mobileNavigation' => $this->primaryNavigation('mobile_navigation'),
        ];
    }

    /**
     * Returns the primary navigation.
     *
     * @return array
     */
    public function primaryNavigation($location)
    {
        $menuData = Navi::build($location);

        if ($menuData->isEmpty()) {
            return null;
        }

        $menu = $menuData->toArray();

        $this->applyAcfMenuFields($menu);

        return $menu;
    }

    /**
     * Returns the mobile navigation.
     *
     * @return array
     */
    public function mobileNavigation($location)
    {
        $menuData = Navi::build($location);

        if ($menuData->isEmpty()) {
            return null;
        }

        $menu = $menuData->toArray();

        $this->applyAcfMenuFields($menu);
    }

    /**
     * Apply primary menu fields to the menu array.
     *
     * @param array $array
     * @return array
     */
    public function applyAcfMenuFields(&$array)
    {
        foreach ($array as $key => &$item) {
            if (is_array($item)) {
                $this->applyAcfMenuFields($item);
            } else {
                $itemID = $item->id;
                $itemSettings = Acf::getField('nav_item_settings', $itemID);
                
                if ($itemSettings) {
                    $item->acf = (object) $itemSettings;
                }
            }
    
            if (is_object($item) && property_exists($item, 'children')) {
                $item->children = $this->applyAcfMenuFields($item->children);
            }
        }
    
        return $array;
    }
}
