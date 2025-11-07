<?php

namespace App\View\Components\UI;

use Roots\Acorn\View\Component;
use App\Utilities\ClassFactory;
use App\Utilities\AttributeFactory;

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
        $classes->apply('inline-flex items-center justify-center font-semibold text-black');

        // Size classes
        switch ($this->size) {
            case 'xs':
                if ($this->equilateral) {
                    $classes->apply('w-4 h-4 text-xs');
                } else {
                    $classes->apply('px-1.5 py-0.5 text-xs');
                }
                break;
            case 'sm':
                if ($this->equilateral) {
                    $classes->apply('w-5 h-5 text-xs');
                } else {
                    $classes->apply('px-2 py-0.5 text-xs');
                }
                break;
            case 'md':
                if ($this->equilateral) {
                    $classes->apply('w-6 h-6 text-sm');
                } else {
                    $classes->apply('px-2.5 py-1 text-sm');
                }
                break;
            case 'lg':
                if ($this->equilateral) {
                    $classes->apply('w-7 h-7 text-base');
                } else {
                    $classes->apply('px-3 py-1.5 text-base');
                }
                break;
            case 'xl':
                if ($this->equilateral) {
                    $classes->apply('w-8 h-8 text-lg');
                } else {
                    $classes->apply('px-3.5 py-2 text-lg');
                }
                break;
        }

        // Pill styling
        if ($this->pill) {
            $classes->apply('rounded-full');
        } else {
            $classes->apply('rounded-md');
        }

        // Theme colors - light backgrounds with black text and darker borders
        switch ($this->themeColor) {
            case 'primary':
                $classes->apply('bg-primary-50 border border-primary-300');
                break;
            case 'secondary':
                $classes->apply('bg-secondary-50 border border-secondary-300');
                break;
            case 'success':
                $classes->apply('bg-green-50 border border-green-300');
                break;
            case 'warning':
                $classes->apply('bg-orange-50 border border-orange-300');
                break;
            case 'danger':
                $classes->apply('bg-red-50 border border-red-300');
                break;
            default:
                $classes->apply('bg-gray-50 border border-gray-200');
                break;
        }

        // Custom class
        if ($this->class) {
            $classes->apply($this->class);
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

