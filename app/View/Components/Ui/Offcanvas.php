<?php

namespace App\View\Components\Ui;

use Roots\Acorn\View\Component;
use Sleak\Support\ClassFactory;
use Sleak\Support\AttributeFactory;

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
     * The offcanvas title id
     *
     * @var string
     */
    public $titleId;

    /**
     * Create the component instance.
     */
    public function __construct(
        /**
         * The offcanvas data ref
         *
         * @var string
         */
        public $dataRef = '',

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
        $this->titleId = $this->titleId();
    }

    public function buildAttributes()
    {
        $classes = new ClassFactory();

        // Base offcanvas wrapper classes
        $classes->apply('offcanvas-wrapper');
        $classes->apply('leading-0');

        $attr = new AttributeFactory();
        $attr->add('class', $classes->get());

        if ($this->name) {
            $attr->add('data-component', $this->name);
        }

        if ($this->dataRef) {
            $attr->add('data-ref', $this->dataRef);
            $attr->add('id', $this->dataRef);
        }

        return $attr->toArray();
    }

    /**
     * Get the title id
     *
     * @return string
     */
    public function titleId():string
    {
        return $this->dataRef . '-title';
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
