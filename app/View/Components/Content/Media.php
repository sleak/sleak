<?php

namespace App\View\Components\Content;

use Roots\Acorn\View\Component;
use App\Utilities\ClassFactory;
use App\Utilities\AttributeFactory;

class Media extends Component
{
    /**
     * Name.
     *
     * @var string
     */
    public $name = 'media';

    /**
     * The media computed html attributes.
     *
     * @var array
     */
    public $attr = [];

    /**
     * The media body size classes.
     *
     * @var string
     */
    public $bodySizeClasses = '';

    /**
     * The media image wrapper classes.
     *
     * @var string
     */
    public $imageWrapperClasses = '';

    /**
     * The media image inner wrapper classes.
     *
     * @var string
     */
    public $imageInnerWrapperClasses = '';

    /**
     * The media after slot classes.
     *
     * @var string
     */
    public $afterClasses = '';

    /**
     * Create the component instance.
     */
    public function __construct(
        /**
         * The media root element.
         *
         * @var string
         */
        public $element = 'div',

        /**
         * The media theme color
         *
         * @var string
         */
        public $themeColor = null,

        /**
         * The media size
         *
         * @var string
         */
        public $size = 'md',

        /**
         * The media alignment
         *
         * @var string
         */
        public $alignment = 'center',

        /**
         * The media image direction
         *
         * @var string
         */
        public $imageDirection = 'left',

        /**
         * The media stretch
         *
         * @var bool
         */
        public $stretch = false,

        /**
         * The media clickable
         *
         * @var bool
         */
        public $clickable = false,

        /**
         * The media class
         *
         * @var string
         */
        public $class = null,
    ) {
        $this->bodySizeClasses = $this->buildBodySizeClasses();
        $this->imageWrapperClasses = $this->buildImageWrapperClasses();
        $this->imageInnerWrapperClasses = $this->buildImageInnerWrapperClasses();
        $this->afterClasses = $this->buildAfterClasses();
        $this->attr = $this->buildAttributes();
    }

    public function buildAttributes()
    {
        $classes = new ClassFactory();

        // Base media classes - always flex-row, never wrap
        $classes->apply('flex flex-row relative');

        // Theme color - only add background if theme color is set (boxed)
        if ($this->themeColor) {
            switch ($this->themeColor) {
                case 'primary':
                    $classes->apply('bg-primary-50');
                    break;
                case 'secondary':
                    $classes->apply('bg-secondary-50');
                    break;
                case 'green':
                    $classes->apply('bg-green-50');
                    break;
                case 'orange':
                    $classes->apply('bg-orange-50');
                    break;
                case 'red':
                    $classes->apply('bg-red-50');
                    break;
                case 'blue':
                    $classes->apply('bg-blue-50');
                    break;
                case 'default':
                    $classes->apply('bg-gray-100');
                    break;
            }

            // Boxed: ensure items stretch to fill height
            $classes->apply('items-stretch');
        } else {
            // Unboxed: add gap between image and body based on size
            switch ($this->size) {
                case 'xs':
                    $classes->apply('gap-2 md:gap-4');
                    break;
                case 'sm':
                    $classes->apply('gap-3 md:gap-5');
                    break;
                case 'md':
                    $classes->apply('gap-5 md:gap-6');
                    break;
                case 'lg':
                    $classes->apply('gap-6 md:gap-7');
                    break;
            }
        }

        // Image direction
        if ($this->imageDirection === 'right') {
            $classes->apply('flex-row-reverse');
        }

        // Alignment - only apply if not boxed (boxed cards use items-stretch, alignment goes on body)
        if (!$this->themeColor) {
            switch ($this->alignment) {
                case 'start':
                    $classes->apply('items-start');
                    break;
                case 'center':
                    $classes->apply('items-center');
                    break;
                case 'end':
                    $classes->apply('items-end');
                    break;
            }
        }

        // Stretch
        if ($this->stretch) {
            $classes->apply('h-full');
        }

        // Clickable - hover zoom effect
        if ($this->clickable) {
            $classes->apply('transition-transform duration-200 ease-in-out hover:scale-102');
        }

        // Focus ring - only for boxed (has theme color)
        if ($this->themeColor) {
            $classes->apply('rounded-xl overflow-hidden focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary-500');
        }

        // Class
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
     * Build the size classes for the body.
     *
     * @return string
     */
    public function buildBodySizeClasses()
    {
        $classes = new ClassFactory();

        // Base classes - flex-1
        $classes->apply('flex-1');

        // Alignment - apply to body when boxed (parent uses items-stretch)
        if ($this->themeColor) {
            switch ($this->alignment) {
                case 'start':
                    $classes->apply('self-start');
                    break;
                case 'center':
                    $classes->apply('self-center');
                    break;
                case 'end':
                    $classes->apply('self-end');
                    break;
            }
        }

        // Only add padding if boxed (has theme color)
        if ($this->themeColor) {
            switch ($this->size) {
                case 'xs':
                    $classes->apply('p-2 md:p-4 text-xs');
                    break;
                case 'sm':
                    $classes->apply('p-3 md:p-5 text-sm');
                    break;
                case 'md':
                    $classes->apply('p-5 md:p-6');
                    break;
                case 'lg':
                    $classes->apply('p-6 md:p-7 text-lg');
                    break;
            }
        } else {
            // Unboxed: only add text size, no padding
            switch ($this->size) {
                case 'xs':
                    $classes->apply('text-xs');
                    break;
                case 'sm':
                    $classes->apply('text-sm');
                    break;
                case 'md':
                    // Default text size
                    break;
                case 'lg':
                    $classes->apply('text-lg');
                    break;
            }
        }

        return $classes->get();
    }

    /**
     * Build the image wrapper classes.
     *
     * @return string
     */
    public function buildImageWrapperClasses()
    {
        $classes = new ClassFactory();

        // Base classes - flex-shrink-0 to prevent shrinking, relative z-10 for layering
        $classes->apply('flex-shrink-0 relative z-10');

        // Image width based on size with responsive breakpoints
        // Smaller on mobile, larger on desktop
        switch ($this->size) {
            case 'xs':
                $classes->apply('w-14 sm:w-16 md:w-20 lg:w-24');
                break;
            case 'sm':
                $classes->apply('w-18 sm:w-20 md:w-24 lg:w-28');
                break;
            case 'md':
                $classes->apply('w-22 sm:w-24 md:w-28 lg:w-36');
                break;
            case 'lg':
                $classes->apply('w-26 sm:w-28 md:w-40 lg:w-44');
                break;
        }

        return $classes->get();
    }

    /**
     * Build the image inner wrapper classes.
     *
     * @return string
     */
    public function buildImageInnerWrapperClasses()
    {
        $classes = new ClassFactory();
        $classes->apply('w-full');

        if ($this->themeColor) {
            $classes->apply('h-full');
        } else {
            $classes->apply('rounded-xl overflow-hidden');
        }

        return $classes->get();
    }

    /**
     * Build the after slot classes.
     *
     * @return string
     */
    public function buildAfterClasses()
    {
        $classes = new ClassFactory();
        $classes->apply('absolute inset-0 z-20');
        
        return $classes->get();
    }

    /**
     * Get the view / contents that represent the component.
     *
     * @return \Illuminate\View\View|string
     */
    public function render()
    {
        return $this->view('components.content.media');
    }
}

