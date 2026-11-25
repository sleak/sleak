<?php

namespace App\View\Components\Forms;

use Roots\Acorn\View\Component;
use Sleak\Support\ClassFactory;
use Sleak\Support\AttributeFactory;

class Select extends Component
{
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
     * The leading icon component name.
     *
     * @var string|null
     */
    public $leadingIconComponent = null;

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
         * Whether the select is disabled.
         *
         * @var bool
         */
        public $disabled = false,

        /**
         * Whether the select is invalid.
         *
         * @var bool
         */
        public $invalid = false,

        /**
         * The select name attribute.
         *
         * @var string
         */
        public $name = '',

        /**
         * The select id.
         *
         * @var string
         */
        public $id = '',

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
         * The leading icon (heroicon name without the heroicon-o- prefix).
         *
         * @var string|null
         */
        public $leadingIcon = null,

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
        $this->leadingIconComponent = $this->leadingIcon ? 'heroicon-o-'.$this->leadingIcon : null;

        $this->wrapperAttrHtml = $this->buildWrapperAttributes();
        $this->attr = $this->buildSelectAttributes();
        //$this->selectAttrHtml = $this->buildSelectAttributesHtml();
    }

    public function buildWrapperAttributes()
    {
        $classes = new ClassFactory();

        // Base wrapper classes - matching Input component wrapper
        $classes->apply('relative w-full');


        if ($this->invalid) {
            $classes->apply('border border-brand-error focus-within:ring-accent');
        } elseif ($this->disabled) {
            $classes->apply('border opacity-50 bg-subtle cursor-not-allowed');
        } else {
            $classes->apply('border border-border-default contrast-more:border-contrast focus-within:ring-accent');
        }

        // Background and rounded corners on wrapper (matching Input)
        $classes->apply('rounded-default bg-page');

        // Focus ring on wrapper when select is focused
        $classes->apply('focus-within:ring-2 focus-within:ring-offset-1 ring-offset-page');

        $attr = new AttributeFactory();
        $attr->add('class', $classes->get());
        $attr->add('data-control', 'true');

        return $attr->get();
    }

    public function buildSelectAttributes()
    {
        $classes = new ClassFactory();

        // Base select classes - minimal styling, matching Input component input styling
        $classes->apply('w-full bg-transparent text-[16px] border-0 focus:outline-none transition-colors duration-200 disabled:cursor-not-allowed disabled:opacity-75 appearance-none');

        $hasLeadingIcon = $this->leadingIcon !== null && $this->leadingIcon !== '';

        // Size variants - padding based on size (matching Input)
        // For multiple selects, use standard padding (no extra right padding for icon)
        switch ($this->size) {
            case 'xs':
                $classes->apply('py-1.5 sm:text-xs');
                $classes->apply($hasLeadingIcon ? 'pl-10' : 'pl-2');
                $classes->apply($this->multiple ? 'pr-2' : 'pr-8');
                break;
            case 'sm':
                $classes->apply('py-2 sm:text-sm');
                $classes->apply($hasLeadingIcon ? 'pl-10' : 'pl-3');
                $classes->apply($this->multiple ? 'pr-3' : 'pr-8');
                break;
            case 'md':
                $classes->apply('py-2.5 sm:text-sm');
                $classes->apply($hasLeadingIcon ? 'pl-10' : 'pl-4');
                $classes->apply($this->multiple ? 'pr-4' : 'pr-10');
                break;
            case 'lg':
                $classes->apply('py-3 sm:text-base');
                $classes->apply($hasLeadingIcon ? 'pl-10' : 'pl-5');
                $classes->apply($this->multiple ? 'pr-5' : 'pr-10');
                break;
            case 'xl':
                $classes->apply('py-3.5 sm:text-lg');
                $classes->apply($hasLeadingIcon ? 'pl-10' : 'pl-6');
                $classes->apply($this->multiple ? 'pr-6' : 'pr-12');
                break;
        }

        if ($this->invalid) {
            $classes->apply('text-brand-error-deep contrast-more:placeholder-brand-error');
        } elseif ($this->disabled) {
            $classes->apply('text-muted contrast-more:placeholder:text-muted');
        } else {
            $classes->apply('text-primary contrast-more:placeholder:text-secondary');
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
        } else {
            $attr->add('id', $this->uniqueId);
        }

        if ($this->multiple) {
            $attr->add('multiple', 'multiple');
        }

        if ($this->disabled) {
            $attr->add('disabled', 'disabled');
        }

        if ($this->invalid) {
            $attr->add('aria-invalid', 'true');
        }

        $attr->add('data-component', 'select');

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

