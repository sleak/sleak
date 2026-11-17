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
        $buttonClasses->apply('relative inline-flex items-center gap-compact justify-center rounded-pill font-medium transition-colors duration-150 cursor-pointer peer-focus:outline-2 peer-focus:outline-offset-2 peer-focus-visible:underline peer-focus-visible:underline-offset-4 peer-hover:underline peer-hover:underline-offset-4');

        // Size variants
        switch ($this->size) {
            case 'sm':
                $buttonClasses->apply('px-4 py-1.5 text-interface');
                break;
            case 'md':
                $buttonClasses->apply('px-5 py-2.5 text-body');
                break;
            case 'lg':
                $buttonClasses->apply('px-6 py-3 text-body');
                break;
        }

        // Theme color and type combinations
        if ($this->themeType === 'solid') {
            $buttonClasses->apply('contrast-more:ring-1 contrast-more:ring-contrast');
            
            switch ($this->themeColor) {
                case 'primary':
                    $buttonClasses->apply('bg-brand-primary-subtle text-contrast peer-checked:bg-brand-primary-deep peer-checked:text-on-inverse peer-focus:outline-brand-primary-deep');
                    break;
                case 'secondary':
                    $buttonClasses->apply('bg-brand-secondary-subtle text-contrast peer-checked:bg-brand-secondary-deep peer-checked:text-on-inverse peer-focus:outline-brand-secondary-deep');
                    break;
                case 'success':
                    $buttonClasses->apply('bg-brand-success-subtle text-contrast peer-checked:bg-brand-success-deep peer-checked:text-on-inverse peer-focus:outline-brand-success-deep');
                    break;
                case 'danger':
                    $buttonClasses->apply('bg-brand-error-subtle text-contrast peer-checked:bg-brand-error-deep peer-checked:text-on-inverse peer-focus:outline-brand-error-deep');
                    break;
                case 'warning':
                    $buttonClasses->apply('bg-brand-warning-subtle text-contrast peer-checked:bg-brand-warning-deep peer-checked:text-on-inverse peer-focus:outline-brand-warning-deep');
                    break;
                default:
                    $buttonClasses->apply('bg-muted text-contrast peer-checked:bg-inverse peer-checked:text-on-inverse peer-focus:outline-border-strong');
                    break;
            }
        } else if ($this->themeType === 'dark') {
            switch ($this->themeColor) {
                case 'primary':
                    $buttonClasses->apply('bg-brand-primary-darker text-brand-primary-subtle peer-checked:bg-brand-primary-darker peer-checked:text-on-inverse peer-focus:outline-brand-primary-deep');
                    break;
                case 'secondary':
                    $buttonClasses->apply('bg-brand-secondary-darker text-brand-secondary-subtle peer-checked:bg-brand-secondary-darker peer-checked:text-on-inverse peer-focus:outline-brand-secondary-deep');
                    break;
                case 'success':
                    $buttonClasses->apply('bg-brand-success-darker text-brand-success-subtle peer-checked:bg-brand-success-darker peer-checked:text-on-inverse peer-focus:outline-brand-success-deep');
                    break;
                case 'danger':
                    $buttonClasses->apply('bg-brand-error-darker text-brand-error-subtle peer-checked:bg-brand-error-darker peer-checked:text-on-inverse peer-focus:outline-brand-error-deep');
                    break;
                case 'warning':
                    $buttonClasses->apply('bg-brand-warning-darker text-brand-warning-subtle peer-checked:bg-brand-warning-darker peer-checked:text-on-inverse peer-focus:outline-brand-warning-deep');
                    break;
                default:
                    $buttonClasses->apply('bg-inverse text-faint peer-checked:bg-inverse peer-checked:text-on-inverse peer-focus:outline-border-strong');
                    break;
            }
        }
        else {            
            switch ($this->themeColor) {
                case 'primary':
                    $buttonClasses->apply('border-2 border-brand-primary-deep text-brand-primary-deep bg-transparent peer-checked:bg-brand-primary-deep peer-checked:text-on-inverse peer-checked:border-brand-primary-deep peer-focus:outline-brand-primary-deep');
                    break;
                case 'secondary':
                    $buttonClasses->apply('border-2 border-brand-secondary-deep text-brand-secondary-deep bg-transparent peer-checked:bg-brand-secondary-deep peer-checked:text-on-inverse peer-checked:border-brand-secondary-deep peer-focus:outline-brand-secondary-deep');
                    break;
                case 'success':
                    $buttonClasses->apply('border-2 border-brand-success-deep text-brand-success-deep bg-transparent peer-checked:bg-brand-success-deep peer-checked:text-on-inverse peer-checked:border-brand-success-deep peer-focus:outline-brand-success-deep');
                    break;
                case 'danger':
                    $buttonClasses->apply('border-2 border-brand-error-deep text-brand-error-deep bg-transparent peer-checked:bg-brand-error-deep peer-checked:text-on-inverse peer-checked:border-brand-error-deep peer-focus:outline-brand-error-deep');
                    break;
                case 'warning':
                    $buttonClasses->apply('border-2 border-brand-warning-deep text-brand-warning-deep bg-transparent peer-checked:bg-brand-warning-deep peer-checked:text-on-inverse peer-checked:border-brand-warning-deep peer-focus:outline-brand-warning-deep');
                    break;
                default:
                    $buttonClasses->apply('border-2 border-border-strong text-secondary bg-transparent peer-checked:bg-inverse peer-checked:text-on-inverse peer-checked:border-border-strong peer-focus:outline-border-strong');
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

