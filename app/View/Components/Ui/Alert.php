<?php

namespace App\View\Components\Ui;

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
     * The alert config.
     *
     * @var array
     */
    protected $config;

    /**
     * The common config.
     *
     * @var array
     */
    protected $commonConfig;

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
        $this->config = config('components.alert', []);
        $this->commonConfig = config('components.common', []);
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
        if (isset($this->config['base'])) {
            $classes->apply($this->config['base']);
        }

        // Type-based styling
        if ($this->type && isset($this->config['themeColor'][$this->type])) {
            $classes->apply($this->config['themeColor'][$this->type]);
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

