<?php

namespace App\View\Components\Modules;

use Roots\Acorn\View\Component;
use Log1x\Navi\Facades\Navi;
use App\Integrations\AdvancedCustomFields\Acf;
use App\View\Navigation\MenuItemEntityEnrichment;

class PrimaryNavigation extends Component
{
    /**
     * Component name.
     *
     * @var string
     */
    public $name = 'primary-navigation';

    /**
     * The menu items.
     *
     * @var array|null
     */
    public $items = null;

    /**
     * Create the component instance.
     */
    public function __construct(
        /**
         * The menu location.
         *
         * @var string
         */
        public string $location = 'primary_navigation',

        /**
         * Additional wrapper classes.
         *
         * @var string|null
         */
        public ?string $class = null,
    ) {
        $this->items = $this->buildMenu();
    }

    /**
     * Build the menu with ACF fields and enrichment.
     *
     * @return array|null
     */
    protected function buildMenu(): ?array
    {
        $menuData = Navi::build($this->location);

        if ($menuData->isEmpty()) {
            return null;
        }

        $menu = $menuData->toArray();

        // Apply ACF menu fields to the menu array
        $this->applyAcfMenuFields($menu);

        // Enrich menu items with icon and color from their associated models
        MenuItemEntityEnrichment::enrichRecursive($menu);

        return $menu;
    }

    /**
     * Apply primary menu fields to the menu array.
     *
     * @param array $array
     * @return array
     */
    protected function applyAcfMenuFields(&$array): array
    {
        foreach ($array as $key => &$item) {
            if (is_array($item)) {
                $this->applyAcfMenuFields($item);
            } else {
                $icon = Acf::getField('nav_item_icon', $item->id);
                $color = Acf::getField('nav_item_color', $item->id);

                // Apply icon: ACF setting
                if ($icon && !empty($icon)) {
                    $item->icon = $icon;
                }

                // Apply color: ACF setting (only if not 'default')
                if ($color && !empty($color) && $color !== 'default') {
                    $item->color = $color;
                } else {
                    $item->color = null;
                }
            }

            if (is_object($item) && property_exists($item, 'children')) {
                $item->children = $this->applyAcfMenuFields($item->children);
            }
        }

        return $array;
    }

    /**
     * Get the view / contents that represent the component.
     *
     * @return \Illuminate\View\View|string
     */
    public function render()
    {
        return $this->view('components.modules.primary-navigation');
    }
}
