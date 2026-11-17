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
        $customClasses->apply('relative flex-shrink-0 border-2 rounded-subtle transition-colors duration-200 peer-focus:ring-1 peer-focus:ring-offset-1');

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
            $customClasses->apply('rounded-pill');
        }

        // State variants
        switch ($this->state) {
            case 'error':
                $customClasses->apply('border-brand-error peer-focus:ring-brand-error peer-checked:bg-brand-error peer-checked:border-brand-error');
                break;
            case 'success':
                $customClasses->apply('border-brand-success peer-focus:ring-brand-success peer-checked:bg-brand-success peer-checked:border-brand-success');
                break;
            case 'disabled':
                $customClasses->apply('border-border-strong opacity-50 cursor-not-allowed');
                $classes->apply('cursor-not-allowed');
                break;
            default:
                $customClasses->apply('border-border-strong peer-focus:ring-accent peer-checked:bg-brand-primary peer-checked:border-brand-primary contrast-more:border-contrast');
                break;
        }

        // Default background
        $customClasses->apply('bg-page');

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
                $wrapperClasses->apply('gap-compact');
                break;
            case 'sm':
                $wrapperClasses->apply('gap-compact');
                break;
            case 'md':
                $wrapperClasses->apply('gap-compact');
                break;
            case 'lg':
                $wrapperClasses->apply('gap-default');
                break;
            case 'xl':
                $wrapperClasses->apply('gap-default');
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

