<?php

namespace App\View\Components\Navigation\VerticalMenuItem;

use App\View\Concerns\RendersSiblingView;
use Illuminate\Support\Str;
use Roots\Acorn\View\Component;

/**
 * One item of <x-navigation.vertical-menu>, rendered recursively for children.
 * VerticalMenu prepares every class string on the item; this component only
 * renders it.
 */
class VerticalMenuItem extends Component
{
    use RendersSiblingView;

    /**
     * Id that links the submenu toggle to its panel.
     */
    public string $controlId;

    /**
     * Create the component instance.
     */
    public function __construct(
        /**
         * A menu item prepared by VerticalMenu (classes, size, children, link attributes).
         *
         * @var object
         */
        public $item,
    ) {
        $this->controlId = 'vm-'.Str::uuid()->toString();
    }
}
