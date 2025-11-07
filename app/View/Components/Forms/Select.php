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

        // Size variants for wrapper
        $sizeClasses = match ($this->size) {
            'xs' => 'text-xs',
            'sm' => 'text-sm',
            'md' => 'text-sm',
            'lg' => 'text-base',
            'xl' => 'text-lg',
            default => 'text-sm',
        };
        
        $classes->apply($sizeClasses);

        // State variants - border and background on wrapper (matching Input)
        switch ($this->state) {
            case 'error':
                $classes->apply('border border-red-500 focus-within:ring-black');
                break;
            case 'success':
                $classes->apply('border border-green-500 focus-within:ring-black');
                break;
            case 'disabled':
                $classes->apply('border opacity-50 bg-gray-100 cursor-not-allowed');
                break;
            default:
                $classes->apply('border border-gray-300 contrast-more:border-black focus-within:ring-primary-500');
                break;
        }

        // Background and rounded corners on wrapper (matching Input)
        $classes->apply('rounded-lg bg-white');

        // Focus ring on wrapper when select is focused
        $classes->apply('focus-within:ring-2 focus-within:ring-offset-1 ring-offset-white');

        $attr = new AttributeFactory();
        $attr->add('class', $classes->get());

        return $attr->get();
    }

    public function buildSelectAttributes()
    {
        $classes = new ClassFactory();

        // Base select classes - minimal styling, matching Input component input styling
        $classes->apply('w-full bg-transparent border-0 focus:outline-none transition-colors duration-200 disabled:cursor-not-allowed disabled:opacity-75 appearance-none');

        // Size variants - padding based on size (matching Input)
        // For multiple selects, use standard padding (no extra right padding for icon)
        switch ($this->size) {
            case 'xs':
                $classes->apply('py-1.5 text-xs');
                $classes->apply('pl-2');
                $classes->apply($this->multiple ? 'pr-2' : 'pr-8');
                break;
            case 'sm':
                $classes->apply('py-2 text-sm');
                $classes->apply('pl-3');
                $classes->apply($this->multiple ? 'pr-3' : 'pr-8');
                break;
            case 'md':
                $classes->apply('py-2.5 text-sm');
                $classes->apply('pl-4');
                $classes->apply($this->multiple ? 'pr-4' : 'pr-10');
                break;
            case 'lg':
                $classes->apply('py-3 text-base');
                $classes->apply('pl-5');
                $classes->apply($this->multiple ? 'pr-5' : 'pr-10');
                break;
            case 'xl':
                $classes->apply('py-3.5 text-lg');
                $classes->apply('pl-6');
                $classes->apply($this->multiple ? 'pr-6' : 'pr-12');
                break;
        }

        // State variants - text color (matching Input)
        switch ($this->state) {
            case 'error':
                $classes->apply('text-red-600 contrast-more:placeholder-red-400');
                break;
            case 'success':
                $classes->apply('text-green-600 contrast-more:placeholder-green-400');
                break;
            case 'disabled':
                $classes->apply('text-muted-foreground contrast-more:placeholder-gray-500');
                break;
            default:
                $classes->apply('text-gray-900 contrast-more:placeholder-gray-700');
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

