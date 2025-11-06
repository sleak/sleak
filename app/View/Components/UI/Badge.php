<?php

namespace App\View\Components\UI;

use Roots\Acorn\View\Component;
use Consid\Helpers\ClassFactory;
use Consid\Helpers\AttributeFactory;

class Badge extends Component
{
    /**
     * Name.
     *
     * @var string
     */
    public $name = 'badge';

    /**
     * The badge computed html attributes.
     *
     * @var array
     */
    public $attr = [];

    /**
     * Create the component instance.
     */
    public function __construct(
        /**
         * The badge size.
         *
         * @var string
         */
        public $size = 'md',

        /**
         * The badge theme color.
         *
         * @var string|false
         */
        public $themeColor = false,

        /**
         * The badge pill style.
         *
         * @var bool
         */
        public $pill = false,

        /**
         * Whether the badge should be equilateral (same width and height).
         *
         * @var bool
         */
        public $equilateral = false,

        /**
         * The badge class.
         *
         * @var string|false
         */
        public $class = false,
    ) {
        $this->attr = $this->buildAttributes();
    }

    public function buildAttributes()
    {
        $classes = new ClassFactory();
        $attributes = new AttributeFactory();

        // Base badge classes
        $classes->add('inline-flex items-center justify-center font-semibold text-black');

        // Size classes
        switch ($this->size) {
            case 'xs':
                if ($this->equilateral) {
                    $classes->add('w-4 h-4 text-xs');
                } else {
                    $classes->add('px-1.5 py-0.5 text-xs');
                }
                break;
            case 'sm':
                if ($this->equilateral) {
                    $classes->add('w-5 h-5 text-xs');
                } else {
                    $classes->add('px-2 py-0.5 text-xs');
                }
                break;
            case 'md':
                if ($this->equilateral) {
                    $classes->add('w-6 h-6 text-sm');
                } else {
                    $classes->add('px-2.5 py-1 text-sm');
                }
                break;
            case 'lg':
                if ($this->equilateral) {
                    $classes->add('w-7 h-7 text-base');
                } else {
                    $classes->add('px-3 py-1.5 text-base');
                }
                break;
            case 'xl':
                if ($this->equilateral) {
                    $classes->add('w-8 h-8 text-lg');
                } else {
                    $classes->add('px-3.5 py-2 text-lg');
                }
                break;
        }

        // Pill styling
        if ($this->pill) {
            $classes->add('rounded-full');
        } else {
            $classes->add('rounded-md');
        }

        // Theme colors - light backgrounds with black text and darker borders
        switch ($this->themeColor) {
            case 'primary':
                $classes->add('bg-primary-50 border border-primary-300');
                break;
            case 'secondary':
                $classes->add('bg-secondary-50 border border-secondary-300');
                break;
            case 'success':
                $classes->add('bg-green-50 border border-green-300');
                break;
            case 'warning':
                $classes->add('bg-orange-50 border border-orange-300');
                break;
            case 'danger':
                $classes->add('bg-red-50 border border-red-300');
                break;
            default:
                $classes->add('bg-gray-50 border border-gray-200');
                break;
        }

        // Custom class
        if ($this->class) {
            $classes->add($this->class);
        }

        $attributes->add('class', $classes->get());

        return $attributes->toArray();
    }

    /**
     * Get the view / contents that represent the component.
     *
     * @return \Illuminate\View\View|string
     */
    public function render()
    {
        return $this->view('components.ui.badge');
    }
}

