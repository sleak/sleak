<?php

namespace App\View\Components\Ui;

use Roots\Acorn\View\Component;
use Sleak\Support\ClassFactory;
use Sleak\Support\AttributeFactory;

class Drawer extends Component
{
    /**
     * Name.
     *
     * @var string
     */
    public $name = 'drawer';

    /**
     * The drawer computed html attributes.
     *
     * @var array
     */
    public $attr = [];

    /**
     * The drawer title id
     *
     * @var string
     */
    public $titleId;

    /**
     * Create the component instance.
     */
    public function __construct(
        /**
         * The drawer data ref
         *
         * @var string
         */
        public $dataRef = '',

        /**
         * The drawer position/align
         * 'start', 'end', 'top', 'bottom'
         *
         * @var string
         */
        public $position = 'end',

        /**
         * The drawer size
         * 'xs', 'sm', 'md', 'lg', 'xl'
         *
         * @var string
         */
        public $size = 'md',

        /**
         * The drawer title
         *
         * @var string
         */
        public $title = '',

        /**
         * Disable page scrolling when drawer is open
         *
         * @var bool
         */
        public $noscroll = true,

        /**
         * Automatically focus first element when drawer opens
         *
         * @var bool
         */
        public $autofocus = true,

        /**
         * The drawer custom attributes.
         *
         * @var array
         */
        public $atts = false,
    ) {
        $this->ensureRef();
        $this->attr = $this->buildAttributes();
        $this->titleId = $this->titleId();
    }

    public function buildAttributes()
    {
        $classes = new ClassFactory();

        $classes->apply('drawer-wrapper');

        $attr = new AttributeFactory();
        $attr->add('class', $classes->get());

        if ($this->name) {
            $attr->add('data-component', $this->name);
        }

        if ($this->dataRef) {
            $attr->add('data-ref', $this->dataRef);
        }

        return $attr->toArray();
    }

    /**
     * Get the title id
     *
     * @return string
     */
    public function titleId(): string
    {
        $this->ensureRef();

        return $this->dataRef.'-title';
    }

    protected function ensureRef(): void
    {
        if ($this->dataRef === '' || $this->dataRef === null) {
            $this->dataRef = 'drawer-'.substr(uniqid(), -8);
        }
    }

    /**
     * Get the view / contents that represent the component.
     *
     * @return \Illuminate\View\View|string
     */
    public function render()
    {
        return $this->view('components.ui.drawer');
    }
}
