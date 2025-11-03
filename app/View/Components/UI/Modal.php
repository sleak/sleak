<?php

namespace App\View\Components\UI;

use Roots\Acorn\View\Component;
use Consid\Helpers\ClassFactory;
use Consid\Helpers\AttributeFactory;

class Modal extends Component
{
    /**
     * Name.
     *
     * @var string
     */
    public $name = 'modal';

    /**
     * The modal computed html attributes.
     *
     * @var array
     */
    public $attr = [];

    /**
     * Create the component instance.
     */
    public function __construct(
        /**
         * The modal size
         * 'xs', 'sm', 'md', 'lg', 'xl'
         *
         * @var string
         */
        public $size = 'md',

        /**
         * The modal title
         *
         * @var string
         */
        public $title = '',

        /**
         * The modal custom attributes.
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

        // Base modal wrapper classes
        $classes->add('modal-wrapper');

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
        return $this->view('components.ui.modal');
    }
}

