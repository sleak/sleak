<?php

namespace App\View\Components\Forms;

use Roots\Acorn\View\Component;
use App\Utilities\ClassFactory;
use App\Utilities\AttributeFactory;

class CheckboxRadio extends Component
{
    /**
     * Name.
     *
     * @var string
     */
    public $name = 'checkbox-radio';

    /**
     * The input computed html attributes.
     *
     * @var array
     */
    public $attr = [];

    /**
     * The wrapper computed html attributes as string.
     *
     * @var string
     */
    public $wrapperAttr = '';

    /**
     * The custom checkbox/radio classes.
     *
     * @var string
     */
    public $customClasses = '';

    /**
     * Create the component instance.
     */
    public function __construct(
        /**
         * The input type ('checkbox' or 'radio').
         *
         * @var string
         */
        public $type = 'checkbox',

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
         * Whether the input is checked.
         *
         * @var bool
         */
        public $checked = false,

        /**
         * Optional inline label text.
         *
         * @var string
         */
        public $label = '',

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
        $this->wrapperAttr = $this->buildWrapperAttributes();
    }

    public function buildAttributes()
    {
        $classes = new ClassFactory();

        // Input classes - hide visually but keep clickable, position to overlay custom element
        $classes->apply('appearance-none opacity-0 absolute inset-0 peer cursor-pointer z-10');

        // Custom checkbox/radio container classes
        $customClasses = new ClassFactory();
        $customClasses->apply('relative flex-shrink-0 border-2 rounded transition-colors duration-200 peer-focus:ring-1 peer-focus:ring-offset-1');

        // Size variants for custom checkbox/radio
        switch ($this->size) {
            case 'xs':
                $customClasses->apply('w-3 h-3');
                break;
            case 'sm':
                $customClasses->apply('w-4 h-4');
                break;
            case 'md':
                $customClasses->apply('w-5 h-5');
                break;
            case 'lg':
                $customClasses->apply('w-6 h-6');
                break;
            case 'xl':
                $customClasses->apply('w-7 h-7');
                break;
        }

        // Radio specific styling (circular)
        if ($this->type === 'radio') {
            $customClasses->apply('rounded-full');
        }

        // State variants
        switch ($this->state) {
            case 'error':
                $customClasses->apply('border-red-500 peer-focus:ring-red-500 peer-checked:bg-red-500 peer-checked:border-red-500');
                break;
            case 'success':
                $customClasses->apply('border-green-500 peer-focus:ring-green-500 peer-checked:bg-green-500 peer-checked:border-green-500');
                break;
            case 'disabled':
                $customClasses->apply('border-gray-700 opacity-50 cursor-not-allowed');
                $classes->apply('cursor-not-allowed');
                break;
            default:
                $customClasses->apply('border-gray-700 peer-focus:ring-primary-500 peer-checked:bg-primary-500 peer-checked:border-primary-500 contrast-more:border-black');
                break;
        }

        // Default background
        $customClasses->apply('bg-white');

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

        if ($this->checked) {
            $attr->add('checked', 'checked');
        }

        if ($this->state === 'disabled') {
            $attr->add('disabled', 'disabled');
        }


        $this->customClasses = $customClasses->get();

        return $attr->toArray();
    }

    public function buildWrapperAttributes()
    {
        $wrapperClasses = new ClassFactory();
        $wrapperClasses->apply('relative inline-flex items-center');

        switch ($this->size) {
            case 'xs':
                $wrapperClasses->apply('gap-1.5');
                break;
            case 'sm':
                $wrapperClasses->apply('gap-2');
                break;
            case 'md':
                $wrapperClasses->apply('gap-2.5');
                break;
            case 'lg':
                $wrapperClasses->apply('gap-3');
                break;
            case 'xl':
                $wrapperClasses->apply('gap-3.5');
                break;
        }

        $attr = new AttributeFactory();
        $attr->add('class', $wrapperClasses->get());

        if ($this->name) {
            $attr->add('data-component', $this->name);
        }

        return $attr->get();
    }

    /**
     * Get the view / contents that represent the component.
     *
     * @return \Illuminate\View\View|string
     */
    public function render()
    {
        return $this->view('components.forms.checkbox-radio');
    }
}

