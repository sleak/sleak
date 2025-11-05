<?php

namespace App\View\Components\Forms;

use Roots\Acorn\View\Component;
use Consid\Helpers\ClassFactory;
use Consid\Helpers\AttributeFactory;

class Input extends Component
{
    /**
     * Name.
     *
     * @var string
     */
    public $name = 'input';

    /**
     * The input computed html attributes.
     *
     * @var array
     */
    public $attr = [];

    /**
     * Create the component instance.
     */
    public function __construct(
        /**
         * The input size.
         *
         * @var string
         */
        public $size = 'md',

        /**
         * The input state.
         *
         * @var string
         */
        public $state = 'default',

        /**
         * The input placeholder.
         *
         * @var string
         */
        public $placeholder = '',

        /**
         * The input type.
         *
         * @var string
         */
        public $type = 'text',

        /**
         * The input name attribute.
         *
         * @var string
         */
        public $inputName = '',

        /**
         * The input id.
         *
         * @var string
         */
        public $id = '',

        /**
         * The input value.
         *
         * @var string
         */
        public $value = '',

        /**
         * The input class.
         *
         * @var string
         */
        public $class = false,

        /**
         * The validation message.
         *
         * @var string
         */
        public $message = '',
    ) {
        $this->attr = $this->buildAttributes();
    }

    public function buildAttributes()
    {
        $classes = new ClassFactory();

        // Base input classes
        $classes->add('block w-full border rounded-md transition-colors duration-200 focus:outline-none focus:ring-1');

        // Size variants matching Button sizes
        switch ($this->size) {
            case 'xs':
                $classes->add('px-2 py-1.5 text-xs');
                break;
            case 'sm':
                $classes->add('px-3 py-2.5 text-sm');
                break;
            case 'md':
                $classes->add('px-4 py-3 text-sm');
                break;
            case 'lg':
                $classes->add('px-5 py-3.5 text-base');
                break;
            case 'xl':
                $classes->add('px-6 py-4 text-lg');
                break;
        }

        // State variants
        switch ($this->state) {
            case 'error':
                $classes->add('border-red-500 text-red-600 focus:ring-red-500 focus:border-red-500');
                break;
            case 'success':
                $classes->add('border-green-500 text-green-600 focus:ring-green-500 focus:border-green-500');
                break;
            case 'disabled':
                $classes->add('opacity-50 cursor-not-allowed bg-gray-100');
                break;
            default:
                $classes->add('border-gray-300 text-gray-900 focus:ring-primary-500 focus:border-primary-500');
                break;
        }

        if ($this->class) {
            $classes->add($this->class);
        }

        $attr = new AttributeFactory();
        $attr->add('class', $classes->get());

        if ($this->type) {
            $attr->add('type', $this->type);
        }

        if ($this->inputName) {
            $attr->add('name', $this->inputName);
        }

        if ($this->id) {
            $attr->add('id', $this->id);
        }

        if ($this->value !== '') {
            $attr->add('value', $this->value);
        }

        if ($this->placeholder) {
            $attr->add('placeholder', $this->placeholder);
        }

        if ($this->state === 'disabled') {
            $attr->add('disabled', 'disabled');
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
        return $this->view('components.forms.input');
    }
}

