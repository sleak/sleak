<?php

namespace App\View\Components\Forms;

use Roots\Acorn\View\Component;
use Sleak\Support\ClassFactory;
use Sleak\Support\AttributeFactory;

class CheckboxRadio extends Component
{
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
         * Whether the control is disabled.
         *
         * @var bool
         */
        public $disabled = false,

        /**
         * Whether the control is invalid.
         *
         * @var bool
         */
        public $invalid = false,

        /**
         * The input name attribute.
         *
         * @var string
         */
        public $name = '',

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
    ) {
        $this->attr = $this->buildAttributes();
        $this->wrapperAttr = $this->buildWrapperAttributes();
    }

    /**
     * Counts radios that have no value, so each one still gets its own id.
     */
    private static int $radioIndex = 0;

    /**
     * Resolved id for this control. Empty until the field context is applied.
     */
    private ?string $resolvedId = null;

    /**
     * Id for this control.
     *
     * An explicit id wins. A radio uses the field id plus its value, so a group
     * does not share one id. A checkbox uses the field id.
     */
    public function controlId(?string $fieldId = null): string
    {
        if ($this->resolvedId !== null) {
            return $this->resolvedId;
        }

        $explicitId = trim((string) $this->id);

        if ($explicitId !== '') {
            return $this->resolvedId = $explicitId;
        }

        $fieldId = trim((string) $fieldId);

        if ($this->type !== 'radio') {
            return $this->resolvedId = $fieldId;
        }

        $suffix = trim((string) preg_replace('/[^A-Za-z0-9_-]+/', '-', (string) $this->value), '-');

        if ($suffix === '') {
            self::$radioIndex++;
            $suffix = 'option-'.self::$radioIndex;
        }

        return $this->resolvedId = ($fieldId !== '' ? $fieldId : 'radio').'-'.$suffix;
    }

    /**
     * Input attributes, including the id and description from the parent field.
     *
     * @return array<string, mixed>
     */
    public function fieldAttributes(?string $fieldId = null, ?string $describedBy = null, mixed $invalid = false): array
    {
        $attr = $this->attr;
        $controlId = $this->controlId($fieldId);

        if ($controlId !== '') {
            $attr['id'] = $controlId;
        }

        if (is_string($describedBy) && $describedBy !== '') {
            $attr['aria-describedby'] = $describedBy;
        }

        if (! empty($invalid)) {
            $attr['aria-invalid'] = 'true';
        }

        return $attr;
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

        if ($this->invalid) {
            $customClasses->apply('border-brand-error peer-focus:ring-brand-error peer-checked:bg-brand-error peer-checked:border-brand-error');
        } elseif ($this->disabled) {
            $customClasses->apply('border-border-strong opacity-50 cursor-not-allowed');
            $classes->apply('cursor-not-allowed');
        } else {
            $customClasses->apply('border-border-strong peer-focus:ring-accent peer-checked:bg-brand-primary peer-checked:border-brand-primary contrast-more:border-contrast');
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

        if ($this->name) {
            $attr->add('name', $this->name);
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

        if ($this->disabled) {
            $attr->add('disabled', 'disabled');
        }

        if ($this->invalid) {
            $attr->add('aria-invalid', 'true');
        }

        $attr->add('data-component', 'checkbox-radio');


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

        $attr->add('data-component', 'checkbox-radio');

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

