<?php

namespace App\View\Components\UI;

use Roots\Acorn\View\Component;
use Consid\Helpers\ClassFactory;
use Consid\Helpers\AttributeFactory;

class Offcanvas extends Component
{
    /**
     * Name.
     *
     * @var string
     */
    public $name = 'offcanvas';

    /**
     * The offcanvas computed html attributes.
     *
     * @var array
     */
    public $attr = [];

    /**
     * Create the component instance.
     */
    public function __construct(
        /**
         * The offcanvas position/align
         * 'start', 'end', 'top', 'bottom'
         *
         * @var string
         */
        public $position = 'end',

        /**
         * The offcanvas size
         * 'xs', 'sm', 'md', 'lg', 'xl'
         *
         * @var string
         */
        public $size = 'md',

        /**
         * The offcanvas title
         *
         * @var string
         */
        public $title = '',

        /**
         * Mobile full width
         *
         * @var bool
         */
        public $mobileFullWidth = false,

        /**
         * Disable page scrolling when offcanvas is open
         *
         * @var bool
         */
        public $noscroll = true,

        /**
         * Automatically focus first element when offcanvas opens
         *
         * @var bool
         */
        public $autofocus = true,

        /**
         * The offcanvas custom attributes.
         *
         * @var array
         */
        public $atts = false,
    ) {
        $this->attr = $this->buildAttributes();
    }

    public function buildAttributes()
    {
        $classes = new ClassFactory();

        // Base offcanvas wrapper classes
        $classes->add('offcanvas-wrapper');

        $attr = new AttributeFactory();
        $attr->add('class', $classes->get());

        if ($this->name) {
            $attr->add('data-component', $this->name);
        }

        return $attr->toArray();
    }

    /**
     * Get the view / contents that represent the component.
     *
     * @return \Illuminate\View\View|string
     */
    public function render()
    {
        return $this->view('components.ui.offcanvas');
    }
}

