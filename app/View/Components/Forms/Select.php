<?php

namespace App\View\Components\Forms;

use Roots\Acorn\View\Component;
use App\Utilities\ClassFactory;
use App\Utilities\AttributeFactory;

class Select extends Component
{
    /**
     * Name.
     *
     * @var string
     */
    public $name = 'select';

    /**
     * The wrapper computed html attributes as string.
     *
     * @var string
     */
    public $wrapperAttrHtml = '';

    /**
     * The select computed html attributes.
     *
     * @var array
     */
    public $attr = [];

    /**
     * The select computed html attributes as string.
     *
     * @var string
     */
    public $selectAttrHtml = '';

    /**
     * Unique ID for this select instance.
     *
     * @var string
     */
    public $uniqueId = '';

    /**
     * Create the component instance.
     */
    public function __construct(
        /**
         * The select size.
         *
         * @var string
         */
        public $size = 'md',

        /**
         * The select state.
         *
         * @var string
         */
        public $state = 'default',

        /**
         * The select name attribute.
         *
         * @var string
         */
        public $inputName = '',

        /**
         * The select id.
         *
         * @var string
         */
        public $id = '',

        /**
         * The label text.
         *
         * @var string
         */
        public $label = '',

        /**
         * The placeholder text when no option is selected.
         *
         * @var string
         */
        public $placeholder = 'Please Select',

        /**
         * The selected value(s). String for single select, array for multiple.
         *
         * @var string|array|null
         */
        public $value = null,

        /**
         * Array of options. Each option should have 'value' and 'label' keys.
         *
         * @var array
         */
        public $options = [],

        /**
         * Whether multiple selection is enabled.
         *
         * @var bool
         */
        public $multiple = false,

        /**
         * The validation message.
         *
         * @var string
         */
        public $message = '',

        /**
         * The select class.
         *
         * @var string
         */
        public $class = false,
    ) {
        // Ensure options is an array
        if (!is_array($this->options)) {
            $this->options = [];
        }

        // Ensure value is properly formatted
        if ($this->multiple && !is_array($this->value)) {
            $this->value = $this->value ? [$this->value] : [];
        } elseif (!$this->multiple && is_array($this->value)) {
            $this->value = !empty($this->value) ? $this->value[0] : null;
        }

        // Generate unique ID
        $this->uniqueId = !empty($this->id) ? $this->id : 'select-' . uniqid();

        $this->wrapperAttrHtml = $this->buildWrapperAttributes();
        $this->attr = $this->buildSelectAttributes();
        //$this->selectAttrHtml = $this->buildSelectAttributesHtml();
    }

    public function buildWrapperAttributes()
    {
        $classes = new ClassFactory();

        // Base wrapper classes - matching Input component wrapper
        $classes->apply('relative w-full');


        // State variants - border and background on wrapper (matching Input)
        switch ($this->state) {
            case 'error':
                $classes->apply('border border-brand-error focus-within:ring-accent');
                break;
            case 'success':
                $classes->apply('border border-brand-success focus-within:ring-accent');
                break;
            case 'disabled':
                $classes->apply('border opacity-50 bg-subtle cursor-not-allowed');
                break;
            default:
                $classes->apply('border border-border-default contrast-more:border-contrast focus-within:ring-accent');
                break;
        }

        // Background and rounded corners on wrapper (matching Input)
        $classes->apply('rounded-default bg-page');

        // Focus ring on wrapper when select is focused
        $classes->apply('focus-within:ring-2 focus-within:ring-offset-1 ring-offset-page');

        $attr = new AttributeFactory();
        $attr->add('class', $classes->get());

        return $attr->get();
    }

    public function buildSelectAttributes()
    {
        $classes = new ClassFactory();

        // Base select classes - minimal styling, matching Input component input styling
        $classes->apply('w-full bg-transparent text-[16px] border-0 focus:outline-none transition-colors duration-200 disabled:cursor-not-allowed disabled:opacity-75 appearance-none');

        // Size variants - padding based on size (matching Input)
        // For multiple selects, use standard padding (no extra right padding for icon)
        switch ($this->size) {
            case 'xs':
                $classes->apply('py-1.5 sm:text-caption');
                $classes->apply('pl-2');
                $classes->apply($this->multiple ? 'pr-2' : 'pr-8');
                break;
            case 'sm':
                $classes->apply('py-2 sm:text-interface');
                $classes->apply('pl-3');
                $classes->apply($this->multiple ? 'pr-3' : 'pr-8');
                break;
            case 'md':
                $classes->apply('py-2.5 sm:text-interface');
                $classes->apply('pl-4');
                $classes->apply($this->multiple ? 'pr-4' : 'pr-10');
                break;
            case 'lg':
                $classes->apply('py-3 sm:text-body');
                $classes->apply('pl-5');
                $classes->apply($this->multiple ? 'pr-5' : 'pr-10');
                break;
            case 'xl':
                $classes->apply('py-3.5 sm:text-preamble');
                $classes->apply('pl-6');
                $classes->apply($this->multiple ? 'pr-6' : 'pr-12');
                break;
        }

        // State variants - text color (matching Input)
        switch ($this->state) {
            case 'error':
                $classes->apply('text-brand-error-deep contrast-more:placeholder-brand-error');
                break;
            case 'success':
                $classes->apply('text-brand-success-deep contrast-more:placeholder-brand-success');
                break;
            case 'disabled':
                $classes->apply('text-muted contrast-more:placeholder:text-muted');
                break;
            default:
                $classes->apply('text-primary contrast-more:placeholder:text-secondary');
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
        } else {
            $attr->add('id', $this->uniqueId);
        }

        if ($this->multiple) {
            $attr->add('multiple', 'multiple');
        }

        if ($this->state === 'disabled') {
            $attr->add('disabled', 'disabled');
        }

        return $attr->toArray();
    }

    public function buildSelectAttributesHtml()
    {
        $attr = new AttributeFactory();
        
        // Add all attributes from buildSelectAttributes()
        $attrArray = $this->buildSelectAttributes();
        foreach ($attrArray as $key => $value) {
            if (is_bool($value)) {
                if ($value) {
                    $attr->add($key, true);
                }
            } else {
                $attr->add($key, $value);
            }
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
        return $this->view('components.forms.select');
    }
}

