<?php

namespace App\View\Components\Forms;

use Roots\Acorn\View\Component;
use Sleak\Support\ClassFactory;
use Sleak\Support\AttributeFactory;

class Textarea extends Component
{
    /**
     * Name.
     *
     * @var string
     */
    public $name = 'textarea';

    /**
     * The textarea computed html attributes.
     *
     * @var array
     */
    public $attr = [];

    /**
     * Create the component instance.
     */
    public function __construct(
        /**
         * The textarea size.
         *
         * @var string
         */
        public $size = 'md',

        /**
         * The textarea state.
         *
         * @var string
         */
        public $state = 'default',

        /**
         * The textarea placeholder.
         *
         * @var string
         */
        public $placeholder = '',

        /**
         * The textarea name attribute.
         *
         * @var string
         */
        public $inputName = '',

        /**
         * The textarea id.
         *
         * @var string
         */
        public $id = '',

        /**
         * The textarea value/content.
         *
         * @var string
         */
        public $value = '',

        /**
         * The number of rows.
         *
         * @var int
         */
        public $rows = 3,

        /**
         * The textarea class.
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

        // Base textarea classes
        $classes->apply('block w-full border text-[16px] rounded-subtle transition-colors duration-200 focus:outline-none focus:ring-2 focus:ring-offset-1 ring-offset-page');

        // Size variants matching Button sizes
        switch ($this->size) {
            case 'xs':
                $classes->apply('px-2 py-1.5 sm:text-caption');
                break;
            case 'sm':
                $classes->apply('px-3 py-2.5 sm:text-interface');
                break;
            case 'md':
                $classes->apply('px-4 py-3 sm:text-interface');
                break;
            case 'lg':
                $classes->apply('px-5 py-3.5 sm:text-body');
                break;
            case 'xl':
                $classes->apply('px-7 py-4 sm:text-preamble');
                break;
        }

        // State variants
        switch ($this->state) {
            case 'error':
                $classes->apply('border-brand-error text-brand-error-deep contrast-more:placeholder-brand-error focus:ring-accent');
                break;
            case 'success':
                $classes->apply('border-brand-success text-brand-success-deep contrast-more:placeholder-brand-success focus:ring-accent');
                break;
            case 'disabled':
                $classes->apply('opacity-50 cursor-not-allowed bg-subtle');
                break;
            default:
                $classes->apply('border-border-default text-primary contrast-more:placeholder:text-secondary focus:ring-accent contrast-more:border-contrast');
                break;
        }

        if ($this->class) {
            $classes->add($this->class);
        }

        $attr = new AttributeFactory();
        $attr->add('class', $classes->get());

        if ($this->inputName) {
            $attr->add('name', $this->inputName);
        }

        if ($this->id) {
            $attr->add('id', $this->id);
        }

        if ($this->rows) {
            $attr->add('rows', $this->rows);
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
        return $this->view('components.forms.textarea');
    }
}

