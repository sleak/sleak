<?php

namespace App\View\Composers;

use App\Integrations\AdvancedCustomFields\Acf;
use Log1x\Navi\Facades\Navi;
use Roots\Acorn\View\Composer;

class Footer extends Composer
{
    /**
     * List of views served by this composer.
     *
     * @var array
     */
    protected static $views = [
        'layouts.footer',
    ];

    /**
     * Data to be passed to the footer before rendering.
     *
     * @return array
     */
    public function with()
    {
        return [
            'footerColumns' => $this->columns(),
        ];
    }

    /**
     * Heading and menu items for each footer column.
     *
     * @return array<int, array{heading: string, items: array}>
     */
    protected function columns(): array
    {
        $columns = [];

        foreach (range(1, 4) as $column) {
            $group = Acf::getOption("footer_column_{$column}");
            $group = is_array($group) ? $group : [];

            $heading = $group["footer_column_{$column}_heading"] ?? '';
            $menu = $group["footer_column_{$column}_menu"] ?? '';

            $columns[] = [
                'heading' => is_string($heading) ? $heading : '',
                'items' => $this->menuItems($menu),
            ];
        }

        return $columns;
    }

    /**
     * Menu items for a selected menu, or none.
     *
     * @param  mixed  $menuId
     * @return array
     */
    protected function menuItems($menuId): array
    {
        if (empty($menuId)) {
            return [];
        }

        $menu = Navi::build($menuId);

        if ($menu->isEmpty()) {
            return [];
        }

        return $menu->toArray();
    }
}
