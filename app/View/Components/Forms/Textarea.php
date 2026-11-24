<?php

namespace App\View\Components\Forms;

use Roots\Acorn\View\Component;
use Sleak\Support\ClassFactory;
use Sleak\Support\AttributeFactory;

class Textarea extends Component
{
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
         * Whether the textarea is disabled.
         *
         * @var bool
         */
        public $disabled = false,

        /**
         * Whether the textarea is invalid.
         *
         * @var bool
         */
        public $invalid = false,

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
        public $name = '',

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
                $classes->apply('px-2 py-1.5 sm:text-xs');
                break;
            case 'sm':
                $classes->apply('px-3 py-2.5 sm:text-sm');
                break;
            case 'md':
                $classes->apply('px-4 py-3 sm:text-sm');
                break;
            case 'lg':
                $classes->apply('px-5 py-3.5 sm:text-base');
                break;
            case 'xl':
                $classes->apply('px-7 py-4 sm:text-lg');
                break;
        }

        if ($this->invalid) {
            $classes->apply('border-brand-error text-brand-error-deep contrast-more:placeholder-brand-error focus:ring-accent');
        } elseif ($this->disabled) {
            $classes->apply('border-border-default opacity-50 cursor-not-allowed bg-subtle');
        } else {
            $classes->apply('border-border-default text-primary contrast-more:placeholder:text-secondary focus:ring-accent contrast-more:border-contrast');
        }

        if ($this->class) {
            $classes->add($this->class);
        }

        $attr = new AttributeFactory();
        $attr->add('class', $classes->get());

        if ($this->name) {
            $attr->add('name', $this->name);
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

        if ($this->disabled) {
            $attr->add('disabled', 'disabled');
        }

        if ($this->invalid) {
            $attr->add('aria-invalid', 'true');
        }

        $attr->add('data-component', 'textarea');
        $attr->add('data-control', 'true');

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

