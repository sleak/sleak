<?php

namespace App\View\Components\Content;

use Roots\Acorn\View\Component;
use Consid\Helpers\ClassFactory;
use Consid\Helpers\AttributeFactory;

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
        $classes->add('flex flex-row rounded-xl overflow-hidden relative');

        // Theme color - only add background if theme color is set (boxed)
        if ($this->themeColor) {
            switch ($this->themeColor) {
                case 'primary':
                    $classes->add('bg-primary-50');
                    break;
                case 'secondary':
                    $classes->add('bg-secondary-50');
                    break;
                case 'green':
                    $classes->add('bg-green-50');
                    break;
                case 'orange':
                    $classes->add('bg-orange-50');
                    break;
                case 'red':
                    $classes->add('bg-red-50');
                    break;
                case 'blue':
                    $classes->add('bg-blue-50');
                    break;
                case 'default':
                    $classes->add('bg-gray-100');
                    break;
            }

            // Boxed: ensure items stretch to fill height
            $classes->add('items-stretch');
        } else {
            // Unboxed: add gap between image and body based on size
            switch ($this->size) {
                case 'xs':
                    $classes->add('gap-2 md:gap-4');
                    break;
                case 'sm':
                    $classes->add('gap-3 md:gap-5');
                    break;
                case 'md':
                    $classes->add('gap-5 md:gap-6');
                    break;
                case 'lg':
                    $classes->add('gap-6 md:gap-7');
                    break;
            }
        }

        // Image direction
        if ($this->imageDirection === 'right') {
            $classes->add('flex-row-reverse');
        }

        // Alignment - only apply if not boxed (boxed cards use items-stretch, alignment goes on body)
        if (!$this->themeColor) {
            switch ($this->alignment) {
                case 'start':
                    $classes->add('items-start');
                    break;
                case 'center':
                    $classes->add('items-center');
                    break;
                case 'end':
                    $classes->add('items-end');
                    break;
            }
        }

        // Stretch
        if ($this->stretch) {
            $classes->add('h-full');
        }

        // Clickable - hover zoom effect
        if ($this->clickable) {
            $classes->add('transition-transform duration-200 ease-in-out hover:scale-102');
        }

        // Focus ring - only for boxed (has theme color)
        if ($this->themeColor) {
            $classes->add('focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary-500');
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
        $classes->add('flex-1');

        // Alignment - apply to body when boxed (parent uses items-stretch)
        if ($this->themeColor) {
            switch ($this->alignment) {
                case 'start':
                    $classes->add('self-start');
                    break;
                case 'center':
                    $classes->add('self-center');
                    break;
                case 'end':
                    $classes->add('self-end');
                    break;
            }
        }

        // Only add padding if boxed (has theme color)
        if ($this->themeColor) {
            switch ($this->size) {
                case 'xs':
                    $classes->add('p-2 md:p-4 text-xs');
                    break;
                case 'sm':
                    $classes->add('p-3 md:p-5 text-sm');
                    break;
                case 'md':
                    $classes->add('p-5 md:p-6');
                    break;
                case 'lg':
                    $classes->add('p-6 md:p-7 text-lg');
                    break;
            }
        } else {
            // Unboxed: only add text size, no padding
            switch ($this->size) {
                case 'xs':
                    $classes->add('text-xs');
                    break;
                case 'sm':
                    $classes->add('text-sm');
                    break;
                case 'md':
                    // Default text size
                    break;
                case 'lg':
                    $classes->add('text-lg');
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
        $classes->add('flex-shrink-0 relative z-10');

        // Image width based on size with responsive breakpoints
        // Smaller on mobile, larger on desktop
        switch ($this->size) {
            case 'xs':
                $classes->add('w-14 sm:w-16 md:w-20 lg:w-24');
                break;
            case 'sm':
                $classes->add('w-18 sm:w-20 md:w-24 lg:w-28');
                break;
            case 'md':
                $classes->add('w-22 sm:w-24 md:w-28 lg:w-36');
                break;
            case 'lg':
                $classes->add('w-26 sm:w-28 md:w-40 lg:w-44');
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
        $classes->add('w-full');

        if ($this->themeColor) {
            $classes->add('h-full');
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
        $classes->add('absolute inset-0 z-20');
        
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

