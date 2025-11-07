<?php

namespace App\View\Components\UI;

use Roots\Acorn\View\Component;
use App\Utilities\ClassFactory;
use App\Utilities\AttributeFactory;

class Alert extends Component
{
    /**
     * Name.
     *
     * @var string
     */
    public $name = 'alert';

    /**
     * The alert computed html attributes.
     *
     * @var array
     */
    public $attr = [];

    /**
     * Create the component instance.
     */
    public function __construct(
        /**
         * The alert element.
         *
         * @var string
         */
        public $element = 'div',

        /**
         * The alert type.
         *
         * @var string
         */
        public $type = 'info',

        /**
         * The alert message.
         *
         * @var string
         */
        public $message = null,

        /**
         * The alert class.
         *
         * @var string
         */
        public $class = false,

        /**
         * The icon name (heroicon name without heroicon-o- prefix).
         *
         * @var string|null
         */
        public $icon = null,
    ) {
        $this->textColorClass = $this->getTextColorClass();
        $this->iconColorClass = $this->getIconColorClass();
        $this->iconComponent = $this->getIconComponent();
        $this->attr = $this->buildAttributes();
    }

    /**
     * The text color class.
     *
     * @var string
     */
    public $textColorClass;

    /**
     * The icon color class.
     *
     * @var string
     */
    public $iconColorClass;

    /**
     * The icon component name.
     *
     * @var string
     */
    public $iconComponent;

    public function buildAttributes()
    {
        $classes = new ClassFactory();

        // Base alert classes
        $classes->apply('rounded-lg border p-4 contrast-more:ring-1 contrast-more:ring-black');

        // Type-based styling
        switch ($this->type) {
            case 'success':
                $classes->apply('bg-green-50 border-green-200');
                break;
            case 'warning':
                $classes->apply('bg-orange-50 border-orange-200');
                break;
            case 'error':
                $classes->apply('bg-red-50 border-red-200');
                break;
            case 'info':
            default:
                $classes->apply('bg-blue-50 border-blue-200');
                break;
        }

        if ($this->class) {
            $classes->add($this->class);
        }

        $attr = new AttributeFactory();
        $attr->add('class', $classes->get());

        if ($this->name) {
            $attr->add('data-component', $this->name);
        }

        return $attr->toArray();
    }

    /**
     * Get the text color class based on type.
     *
     * @return string
     */
    public function getTextColorClass()
    {
        return match ($this->type) {
            'success' => 'text-green-800',
            'warning' => 'text-orange-800',
            'error' => 'text-red-800',
            default => 'text-blue-800'
        };
    }

    /**
     * Get the icon color class based on type.
     *
     * @return string
     */
    public function getIconColorClass()
    {
        return match ($this->type) {
            'success' => 'text-green-600',
            'warning' => 'text-orange-600',
            'error' => 'text-red-600',
            default => 'text-blue-600'
        };
    }

    /**
     * Get the icon component name based on icon prop or type.
     *
     * @return string
     */
    public function getIconComponent()
    {
        if ($this->icon) {
            return "heroicon-o-{$this->icon}";
        }

        return match ($this->type) {
            'success' => 'heroicon-o-check-circle',
            'warning' => 'heroicon-o-exclamation-triangle',
            'error' => 'heroicon-o-x-circle',
            default => 'heroicon-o-information-circle'
        };
    }

    /**
     * Get the view / contents that represent the component.
     *
     * @return \Illuminate\View\View|string
     */
    public function render()
    {
        return $this->view('components.ui.alert');
    }
}

