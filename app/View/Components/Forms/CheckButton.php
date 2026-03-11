<?php

namespace App\View\Components\Forms;

use Roots\Acorn\View\Component;
use App\Utilities\ClassFactory;
use App\Utilities\AttributeFactory;

class CheckButton extends Component
{
    /**
     * Name.
     *
     * @var string
     */
    public $name = 'check-button';

    /**
     * The input computed html attributes.
     *
     * @var array
     */
    public $attr = [];

    /**
     * The button computed html attributes as string.
     *
     * @var string
     */
    public $buttonAttr = '';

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
         * The button size.
         *
         * @var string
         */
        public $size = 'md',

        /**
         * The theme color.
         *
         * @var string
         */
        public $themeColor = 'default',

        /**
         * The theme type ('solid' or 'outline').
         *
         * @var string
         */
        public $themeType = 'solid',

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
         * Optional label text (displayed inside button).
         *
         * @var string
         */
        public $label = '',

        /**
         * The button class.
         *
         * @var string
         */
        public $class = false,
    ) {
        $this->attr = $this->buildAttributes();
        $this->buttonAttr = $this->buildButtonAttributes();
    }

    public function buildAttributes()
    {
        $classes = new ClassFactory();

        // Input classes - hide visually but keep clickable, position to overlay button
        $classes->apply('appearance-none opacity-0 absolute inset-0 peer cursor-pointer z-10');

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

        return $attr->toArray();
    }

    public function buildButtonAttributes()
    {
        $buttonClasses = new ClassFactory();

        // Base button classes
        $buttonClasses->apply('relative inline-flex items-center gap-2 justify-center rounded-full font-medium transition-colors duration-150 cursor-pointer peer-focus:outline-2 peer-focus:outline-offset-2 peer-focus-visible:underline peer-focus-visible:underline-offset-4 peer-hover:underline peer-hover:underline-offset-4');

        // Size variants
        switch ($this->size) {
            case 'sm':
                $buttonClasses->apply('px-4 py-1.5 text-sm');
                break;
            case 'md':
                $buttonClasses->apply('px-5 py-2.5 text-base');
                break;
            case 'lg':
                $buttonClasses->apply('px-6 py-3 text-base');
                break;
        }

        // Theme color and type combinations
        if ($this->themeType === 'solid') {
            $buttonClasses->apply('contrast-more:ring-1 contrast-more:ring-black');
            
            switch ($this->themeColor) {
                case 'primary':
                    $buttonClasses->apply('bg-primary-200 text-black peer-checked:bg-primary-800 peer-checked:text-white peer-focus:outline-primary-600');
                    break;
                case 'secondary':
                    $buttonClasses->apply('bg-secondary-200 text-black peer-checked:bg-secondary-800 peer-checked:text-white peer-focus:outline-secondary-600');
                    break;
                case 'success':
                    $buttonClasses->apply('bg-success-200 text-black peer-checked:bg-success-800 peer-checked:text-white peer-focus:outline-success-600');
                    break;
                case 'danger':
                    $buttonClasses->apply('bg-danger-200 text-black peer-checked:bg-danger-800 peer-checked:text-white peer-focus:outline-danger-600');
                    break;
                case 'warning':
                    $buttonClasses->apply('bg-warning-200 text-black peer-checked:bg-warning-800 peer-checked:text-white peer-focus:outline-warning-600');
                    break;
                default:
                    $buttonClasses->apply('bg-gray-200 text-black peer-checked:bg-gray-800 peer-checked:text-white peer-focus:outline-gray-600');
                    break;
            }
        } else if ($this->themeType === 'dark') {
            switch ($this->themeColor) {
                case 'primary':
                    $buttonClasses->apply('bg-primary-700 text-primary-100 peer-checked:bg-primary-950 peer-checked:text-white peer-focus:outline-primary-600');
                    break;
                case 'secondary':
                    $buttonClasses->apply('bg-secondary-700 text-secondary-100 peer-checked:bg-secondary-950 peer-checked:text-white peer-focus:outline-secondary-600');
                    break;
                case 'success':
                    $buttonClasses->apply('bg-success-700 text-success-100 peer-checked:bg-success-950 peer-checked:text-white peer-focus:outline-success-600');
                    break;
                case 'danger':
                    $buttonClasses->apply('bg-danger-700 text-danger-100 peer-checked:bg-danger-950 peer-checked:text-white peer-focus:outline-danger-600');
                    break;
                case 'warning':
                    $buttonClasses->apply('bg-warning-700 text-warning-100 peer-checked:bg-warning-950 peer-checked:text-white peer-focus:outline-warning-600');
                    break;
                default:
                    $buttonClasses->apply('bg-gray-700 text-gray-100 peer-checked:bg-gray-950 peer-checked:text-white peer-focus:outline-gray-600');
                    break;
            }
        }
        else {            
            switch ($this->themeColor) {
                case 'primary':
                    $buttonClasses->apply('border-2 border-primary-800 text-primary-800 bg-transparent peer-checked:bg-primary-600 peer-checked:text-white peer-checked:border-primary-600 peer-focus:outline-primary-600');
                    break;
                case 'secondary':
                    $buttonClasses->apply('border-2 border-secondary-800 text-secondary-800 bg-transparent peer-checked:bg-secondary-600 peer-checked:text-white peer-checked:border-secondary-600 peer-focus:outline-secondary-600');
                    break;
                case 'success':
                    $buttonClasses->apply('border-2 border-success-800 text-success-800 bg-transparent peer-checked:bg-success-600 peer-checked:text-white peer-checked:border-success-600 peer-focus:outline-success-600');
                    break;
                case 'danger':
                    $buttonClasses->apply('border-2 border-danger-800 text-danger-800 bg-transparent peer-checked:bg-danger-600 peer-checked:text-white peer-checked:border-danger-600 peer-focus:outline-danger-600');
                    break;
                case 'warning':
                    $buttonClasses->apply('border-2 border-warning-800 text-warning-800 bg-transparent peer-checked:bg-warning-600 peer-checked:text-white peer-checked:border-warning-600 peer-focus:outline-warning-600');
                    break;
                default:
                    $buttonClasses->apply('border-2 border-gray-800 text-gray-800 bg-transparent peer-checked:bg-gray-600 peer-checked:text-white peer-checked:border-gray-600 peer-focus:outline-gray-600');
                    break;
            }
        }

        $attr = new AttributeFactory();
        $attr->add('class', $buttonClasses->get());

        if ($this->name) {
            $attr->add('data-component', $this->name);
        }

        if ($this->id) {
            $attr->add('for', $this->id);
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
        return $this->view('components.forms.check-button');
    }
}

