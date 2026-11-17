<?php

namespace App\View\Components\Forms;

use Roots\Acorn\View\Component;
use App\Utilities\ClassFactory;
use App\Utilities\AttributeFactory;

class Combobox extends Component
{
    /**
     * Name.
     *
     * @var string
     */
    public $name = 'combobox';

    /**
     * The wrapper computed html attributes as string.
     *
     * @var array
     */
    public $wrapperAttr = [];

    /**
     * The button wrapper computed html attributes as string.
     *
     * @var string
     */
    public $buttonWrapperAttrHtml = '';

    /**
     * The button computed html attributes as string.
     *
     * @var string
     */
    public $buttonAttrHtml = '';

    /**
     * The list computed html attributes as string.
     *
     * @var string
     */
    public $listAttrHtml = '';

    /**
     * Unique ID for this combobox instance.
     *
     * @var string
     */
    public $uniqueId = '';

    /**
     * List ID for aria-controls.
     *
     * @var string
     */
    public $listId = '';

    /**
     * Input ID for the hidden input field.
     *
     * @var string
     */
    public $inputId = '';

    /**
     * Initial selected option(s) for Alpine.js.
     *
     * @var array|object|null
     */
    public $initialSelected = null;

    /**
     * Options JSON for Alpine.js.
     *
     * @var string
     */
    public $optionsJson = '';

    /**
     * Alpine.js data attributes JSON.
     *
     * @var string
     */
    public $alpineDataJson = '';

    /**
     * Create the component instance.
     */
    public function __construct(
        /**
         * Whether multiple selection is enabled.
         *
         * @var bool
         */
        public $multiple = false,

        /**
         * Whether search functionality is enabled.
         *
         * @var bool
         */
        public $searchable = false,

        /**
         * Array of options. Each option should have 'value' and 'label' keys.
         *
         * @var array
         */
        public $options = [],

        /**
         * The combobox size.
         *
         * @var string
         */
        public $size = 'md',

        /**
         * The combobox state.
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
         * @var string|array
         */
        public $value = null,

        /**
         * The validation message.
         *
         * @var string
         */
        public $message = '',

        /**
         * Additional wrapper classes.
         *
         * @var string|false
         */
        public $class = false,

        /**
         * Optional Livewire wire:model for two-way binding.
         *
         * @var string
         */
        public $wireModel = '',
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

        // Generate unique IDs
        $this->uniqueId = !empty($this->id) ? $this->id : 'combobox-' . uniqid();
        $this->listId = $this->uniqueId . '-list';
        $this->inputId = $this->uniqueId . '-input';

        // Get initial selected option(s)
        $this->initialSelected = $this->getInitialSelected();

        // Prepare options JSON
        $this->optionsJson = json_encode($this->options);

        // Prepare Alpine.js data as JSON
        $alpineData = [
            'multiple' => $this->multiple,
            'searchable' => $this->searchable,
            'options' => $this->options,
            'initialSelected' => $this->initialSelected,
            'placeholder' => $this->placeholder,
        ];

        if (!empty($this->wireModel)) {
            $alpineData['wireModel'] = $this->wireModel;
        }

        $this->alpineDataJson = json_encode($alpineData, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);

        $this->wrapperAttr = $this->buildWrapperAttributes();
        $this->buttonWrapperAttrHtml = $this->buildButtonWrapperAttributes();
        $this->buttonAttrHtml = $this->buildButtonAttributes();
        $this->listAttrHtml = $this->buildListAttributes();
    }

    public function buildWrapperAttributes()
    {
        $classes = new ClassFactory();

        // Base wrapper classes
        $classes->apply('w-full flex flex-col gap-subtle');

        // Size variants
        $sizeClasses = match ($this->size) {
            'xs' => 'text-caption',
            'sm' => 'text-interface',
            'md' => 'text-interface',
            'lg' => 'text-body',
            'xl' => 'text-preamble',
            default => 'text-interface',
        };
        $classes->apply($sizeClasses);

        if ($this->class) {
            $classes->add($this->class);
        }

        $attr = new AttributeFactory();
        $attr->add('class', $classes->get());

        return $attr->toArray();
    }

    public function buildButtonWrapperAttributes()
    {
        $classes = new ClassFactory();

        // Base wrapper classes - matching Input component wrapper
        $classes->apply('relative w-full');

        // Size variants for wrapper
        $sizeClasses = match ($this->size) {
            'xs' => 'text-caption',
            'sm' => 'text-interface',
            'md' => 'text-interface',
            'lg' => 'text-body',
            'xl' => 'text-preamble',
            default => 'text-interface',
        };
        
        $classes->apply($sizeClasses);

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

        // Focus ring on wrapper when button is focused
        $classes->apply('focus-within:ring-2 focus-within:ring-offset-1 ring-offset-page');

        $attr = new AttributeFactory();
        $attr->add('class', $classes->get());

        return $attr->get();
    }

    public function buildButtonAttributes()
    {
        $classes = new ClassFactory();

        // Base button classes - minimal styling, matching Input component input styling
        $classes->apply('w-full bg-transparent border-0 focus:outline-none transition-colors duration-200 disabled:cursor-not-allowed disabled:opacity-75 inline-flex items-center justify-between gap-compact whitespace-nowrap');

        // Size variants - padding based on size (matching Input)
        switch ($this->size) {
            case 'xs':
                $classes->apply('py-1.5 text-caption');
                $classes->apply('pl-2 pr-2');
                break;
            case 'sm':
                $classes->apply('py-2 text-interface');
                $classes->apply('pl-3 pr-3');
                break;
            case 'md':
                $classes->apply('py-2.5 text-interface');
                $classes->apply('pl-4 pr-4');
                break;
            case 'lg':
                $classes->apply('py-3 text-body');
                $classes->apply('pl-5 pr-5');
                break;
            case 'xl':
                $classes->apply('py-3.5 text-preamble');
                $classes->apply('pl-6 pr-6');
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

        $attr = new AttributeFactory();
        $attr->add('class', $classes->get());
        $attr->add('type', 'button');
        $attr->add('role', 'combobox');

        $attr->add('aria-controls', $this->listId);
        $attr->add('aria-haspopup', 'listbox');

        if ($this->state === 'disabled') {
            $attr->add('disabled', 'disabled');
        }

        return $attr->get();
    }

    public function buildListAttributes()
    {
        $classes = new ClassFactory();

        // Base list classes
        $classes->apply('absolute z-30 left-0 top-full mt-1 w-full flex max-h-80 flex-col overflow-hidden overflow-y-auto border bg-page rounded-default shadow-lg p-2');

        // State variants
        switch ($this->state) {
            case 'error':
                $classes->apply('border-brand-error');
                break;
            case 'success':
                $classes->apply('border-brand-success');
                break;
            default:
                $classes->apply('border-border-default contrast-more:border-contrast');
                break;
        }

        $attr = new AttributeFactory();
        $attr->add('class', $classes->get());
        $attr->add('role', 'listbox');

        $attr->add('id', $this->listId);

        $label = $this->label ?: $this->inputName ?: 'combobox';
        $attr->add('aria-label', $label . ' list');

        return $attr->get();
    }

    /**
     * Get the initial selected option(s) for Alpine.js.
     *
     * @return array|object|null
     */
    public function getInitialSelected()
    {
        if ($this->multiple) {
            if (empty($this->value)) {
                return [];
            }

            // Return array of selected option objects
            $selectedValues = (array)$this->value;

            return array_values(array_filter($this->options, function ($option) use ($selectedValues) {
                $optionValue = $option['value'] ?? $option['label'] ?? null;

                return in_array($optionValue, $selectedValues);
            }));
        } else {
            if (empty($this->value)) {
                return null;
            }

            // Return single selected option object
            foreach ($this->options as $option) {
                $optionValue = $option['value'] ?? $option['label'] ?? null;

                if ($optionValue === $this->value) {
                    return $option;
                }
            }

            return null;
        }
    }

    /**
     * Get the view / contents that represent the component.
     *
     * @return \Illuminate\View\View|string
     */
    public function render()
    {
        return $this->view('components.forms.combobox');
    }
}

