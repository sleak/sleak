<?php

namespace App\View\Components\Forms;

use Roots\Acorn\View\Component;
use App\Utilities\ClassFactory;
use App\Utilities\AttributeFactory;

class Input extends Component
{
    /**
     * Name.
     *
     * @var string
     */
    public $name = 'input';

    /**
     * The wrapper computed html attributes as string.
     *
     * @var string
     */
    public $wrapperAttrHtml = '';

    /**
     * The input computed html attributes.
     *
     * @var array
     */
    public $attr = [];

    /**
     * The input computed html attributes as string.
     *
     * @var string
     */
    public $attrHtml = '';

    /**
     * The input attributes for password toggle (without type).
     *
     * @var string
     */
    public $inputAttrHtml = '';

    /**
     * The leading icon component name.
     *
     * @var string|null
     */
    public $leadingIconComponent = null;

    /**
     * The trailing icon component name.
     *
     * @var string|null
     */
    public $trailingIconComponent = null;

    /**
     * Whether password toggle is enabled.
     *
     * @var bool
     */
    public $hasPasswordToggle = false;

    /**
     * Whether mask is enabled.
     *
     * @var bool
     */
    public $hasMask = false;

    /**
     * Create the component instance.
     */
    public function __construct(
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
         * The input placeholder.
         *
         * @var string
         */
        public $placeholder = '',

        /**
         * The input type.
         *
         * @var string
         */
        public $type = 'text',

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

        /**
         * The leading icon (heroicon name without heroicon-o- prefix).
         *
         * @var string|null
         */
        public $leadingIcon = null,

        /**
         * The trailing icon (heroicon name without heroicon-o- prefix).
         *
         * @var string|null
         */
        public $trailingIcon = null,

        /**
         * Enable password visibility toggle (auto-enabled for password type).
         *
         * @var bool|null
         */
        public $showPasswordToggle = null,

        /**
         * Alpine.js mask pattern (e.g., "(999) 999-9999").
         *
         * @var string|null
         */
        public $mask = null,

        /**
         * The autocomplete attribute.
         *
         * @var string
         */
        public $autocomplete = '',
    ) {
        // Auto-enable password toggle for password type
        if ($this->type === 'password' && $this->showPasswordToggle === null) {
            $this->showPasswordToggle = true;
        }

        // Set flags
        $this->hasPasswordToggle = $this->showPasswordToggle && $this->type === 'password';
        $this->hasMask = !empty($this->mask);

        // Build icon component names
        $this->leadingIconComponent = $this->leadingIcon ? "heroicon-o-{$this->leadingIcon}" : null;
        $this->trailingIconComponent = ($this->trailingIcon && !$this->hasPasswordToggle) ? "heroicon-o-{$this->trailingIcon}" : null;

        $this->wrapperAttrHtml = $this->buildWrapperAttributes();
        $this->attr = $this->buildAttributes();
        $this->attrHtml = $this->buildAttributesHtml();
        $this->inputAttrHtml = $this->buildInputAttributesHtml();
    }

    public function buildWrapperAttributes()
    {
        $classes = new ClassFactory();

        // Base wrapper classes - relative positioning for absolute icon placement
        $classes->apply('relative w-full');

        // Size variants for wrapper (affects input padding)
        $sizeClasses = match ($this->size) {
            'xs' => 'text-xs',
            'sm' => 'text-sm',
            'md' => 'text-sm',
            'lg' => 'text-base',
            'xl' => 'text-lg',
            default => 'text-sm',
        };
        $classes->apply($sizeClasses);

        // State variants - border and background on wrapper
        switch ($this->state) {
            case 'error':
                $classes->apply('border border-red-500 focus-within:ring-black');
                break;
            case 'success':
                $classes->apply('border border-green-500 focus-within:ring-black');
                break;
            case 'disabled':
                $classes->apply('border bg-gray-100 opacity-50 cursor-not-allowed');
                break;
            default:
                $classes->apply('border border-gray-300 contrast-more:border-black focus-within:ring-primary-500');
                break;
        }

        // Background and rounded corners on wrapper (matching penguinui)
        $classes->apply('rounded-lg bg-white');

        // Focus ring on wrapper when input is focused
        $classes->apply('focus-within:ring-2 focus-within:ring-offset-1 ring-offset-white');

        $attr = new AttributeFactory();
        $attr->add('class', $classes->get());

        return $attr->get();
    }

    public function buildAttributes()
    {
        $classes = new ClassFactory();

        // Base input classes - minimal styling, padding adjusted for icons
        $classes->apply('w-full bg-transparent border-0 focus:outline-none focus-visible:outline-2 focus-visible:outline-offset-1 transition-colors duration-200 disabled:cursor-not-allowed disabled:opacity-75');

        // Size variants - padding based on size and icon presence
        $hasLeadingIcon = $this->leadingIcon !== null;
        $hasTrailing = $this->showPasswordToggle || $this->trailingIcon !== null;

        switch ($this->size) {
            case 'xs':
                $classes->apply('py-1.5 text-xs');
                $classes->apply($hasLeadingIcon ? 'pl-10' : 'pl-2');
                $classes->apply($hasTrailing ? 'pr-10' : 'pr-2');
                break;
            case 'sm':
                $classes->apply('py-2 text-sm');
                $classes->apply($hasLeadingIcon ? 'pl-10' : 'pl-3');
                $classes->apply($hasTrailing ? 'pr-10' : 'pr-3');
                break;
            case 'md':
                $classes->apply('py-2.5 text-sm');
                $classes->apply($hasLeadingIcon ? 'pl-10' : 'pl-4');
                $classes->apply($hasTrailing ? 'pr-10' : 'pr-4');
                break;
            case 'lg':
                $classes->apply('py-3 text-base');
                $classes->apply($hasLeadingIcon ? 'pl-10' : 'pl-5');
                $classes->apply($hasTrailing ? 'pr-10' : 'pr-5');
                break;
            case 'xl':
                $classes->apply('py-3.5 text-lg');
                $classes->apply($hasLeadingIcon ? 'pl-10' : 'pl-7');
                $classes->apply($hasTrailing ? 'pr-10' : 'pr-7');
                break;
        }

        // State variants - text color and focus ring
        switch ($this->state) {
            case 'error':
                $classes->apply('text-red-600 contrast-more:placeholder-red-400 focus-visible:outline-red-500');
                break;
            case 'success':
                $classes->apply('text-green-600 contrast-more:placeholder-green-400 focus-visible:outline-green-500');
                break;
            case 'disabled':
                break;
            default:
                $classes->apply('text-gray-900 contrast-more:placeholder-gray-700 focus-visible:outline-primary-500');
                break;
        }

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

        if ($this->placeholder) {
            $attr->add('placeholder', $this->placeholder);
        }

        if ($this->autocomplete) {
            $attr->add('autocomplete', $this->autocomplete);
        }

        if ($this->state === 'disabled') {
            $attr->add('disabled', 'disabled');
        }

        if ($this->name) {
            $attr->add('data-component', $this->name);
        }

        return $attr->toArray();
    }

    public function buildAttributesHtml()
    {
        $attr = new AttributeFactory();
        
        // Add all attributes from buildAttributes()
        $attrArray = $this->buildAttributes();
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

    public function buildInputAttributesHtml()
    {
        // Build input attributes excluding type for password toggle
        $inputAttr = $this->buildAttributes();
        if ($this->hasPasswordToggle) {
            unset($inputAttr['type']);
        }

        $attr = new AttributeFactory();
        foreach ($inputAttr as $key => $value) {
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
        return $this->view('components.forms.input');
    }
}

