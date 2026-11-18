<?php

namespace App\View\Components\Forms;

use Roots\Acorn\View\Component;
use Sleak\Support\ClassFactory;
use Sleak\Support\AttributeFactory;

class Label extends Component
{
    /**
     * Name.
     *
     * @var string
     */
    public $name = 'label';

    /**
     * The label computed html attributes.
     *
     * @var array
     */
    public $attr = [];

    /**
     * Create the component instance.
     */
    public function __construct(
        /**
         * The label for attribute (connects to input id).
         *
         * @var string
         */
        public $for = '',

        /**
         * Whether the field is optional (if true, hides asterisk).
         *
         * @var bool
         */
        public $optional = false,

        /**
         * The label class.
         *
         * @var string
         */
        public $class = false,
    ) {
        $this->attr = $this->buildAttributes();
    }

    public function buildAttributes()
    {
        $classes = new ClassFactory();

        // Base label classes
        $classes->apply('block text-interface font-medium text-muted');

        if ($this->class) {
            $classes->add($this->class);
        }

        $attr = new AttributeFactory();
        $attr->add('class', $classes->get());

        if ($this->for) {
            $attr->add('for', $this->for);
        }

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
        return $this->view('components.forms.label');
    }
}

