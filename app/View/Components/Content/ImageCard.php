<?php

namespace App\View\Components\Content;

use Roots\Acorn\View\Component;
use App\Utilities\ClassFactory;
use App\Utilities\AttributeFactory;

class ImageCard extends Component
{
    /**
     * Name.
     *
     * @var string
     */
    public $name = 'image-card';

    /**
     * The card computed html attributes.
     *
     * @var array
     */
    public $attr = [];

    /**
     * The card image aspect ratio classes.
     *
     * @var string
     */
    public $aspectRatioClasses = '';

    /**
     * The card body classes.
     *
     * @var string
     */
    public $bodyClasses = '';

    /**
     * The card slot attributes.
     *
     * @var string
     */
    public $slotAttributes = '';

    /**
     * The card image wrapper classes.
     *
     * @var string
     */
    public $imageWrapperClasses = '';

    /**
     * The card image controls classes.
     *
     * @var string
     */
    public $imageControlsClasses = '';

    /**
     * The card overlay classes.
     *
     * @var string
     */
    public $overlayClasses = '';

    /**
     * The card aspect ratio wrapper classes.
     *
     * @var string
     */
    public $aspectRatioWrapperClasses = '';

    /**
     * Create the component instance.
     */
    public function __construct(
        /**
         * The card root element.
         *
         * @var string
         */
        public $element = 'div',

        /**
         * The card image aspect ratio
         *
         * @var string
         */
        public $aspectRatio = 'landscape',

        /**
         * The card stretch
         *
         * @var bool
         */
        public $stretch = false,

        /**
         * The card clickable
         *
         * @var bool
         */
        public $clickable = false,

        /**
         * Whether to show the overlay
         *
         * @var bool
         */
        public $overlay = true,

        /**
         * The card class
         *
         * @var string
         */
        public $class = null,
    ) {
        $this->bodyClasses = $this->buildBodyClasses();
        $this->slotAttributes = $this->buildSlotAttributes();
        $this->imageWrapperClasses = $this->buildImageWrapperClasses();
        $this->imageControlsClasses = $this->buildImageControlsClasses();
        $this->overlayClasses = $this->buildOverlayClasses();
        $this->aspectRatioWrapperClasses = $this->buildAspectRatioWrapperClasses();
        $this->attr = $this->buildAttributes();
    }

    public function buildAttributes()
    {
        $classes = new ClassFactory();

        // Base card classes
        $classes->apply('rounded-xl overflow-hidden relative contrast-more:ring-1 contrast-more:ring-black @container');

        // Stretch
        if ($this->stretch) {
            $classes->apply('h-full flex flex-col');
        }

        // Clickable - add group class for image zoom effect
        if ($this->clickable) {
            $classes->apply('group');
        }

        // Focus ring
        $classes->apply('focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary-500');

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
     * Build the image wrapper classes.
     *
     * @return string
     */
    public function buildImageWrapperClasses()
    {
        $classes = new ClassFactory();
        $classes->apply('absolute inset-0 z-0 overflow-hidden');

        if ($this->clickable) {
            $classes->apply('transition-transform duration-300 ease-in-out group-hover:scale-105');
        }

        return $classes->get();
    }

    /**
     * Build the body classes.
     *
     * @return string
     */
    public function buildBodyClasses()
    {
        $classes = new ClassFactory();
        $classes->apply('px-6 py-5 space-y-3 absolute bottom-0 left-0 right-0 z-15');

        return $classes->get();
    }

    /**
     * Build the slot attributes.
     *
     * @return string
     */
    public function buildSlotAttributes()
    {
        $classes = new ClassFactory();
        $classes->apply('alternate space-y-1');

        $attributes = new AttributeFactory();
        $attributes->add('class', $classes->get());

        return $attributes->get();
    }

    /**
     * Build the image controls classes.
     *
     * @return string
     */
    public function buildImageControlsClasses()
    {
        $classes = new ClassFactory();
        $classes->apply('absolute inset-0');

        return $classes->get();
    }

    /**
     * Build the overlay classes.
     *
     * @return string
     */
    public function buildOverlayClasses()
    {
        $classes = new ClassFactory();
        $classes->apply('absolute inset-0 z-5 bg-gradient-to-t from-black/90 via-black/30 dark:via-white/30 dark:from-white/90 to-transparent pointer-events-none');

        return $classes->get();
    }

    /**
     * Build the aspect ratio wrapper classes.
     *
     * @return string
     */
    public function buildAspectRatioWrapperClasses()
    {
        $classes = new ClassFactory();
        $classes->apply('w-full relative');

        if ($this->aspectRatio) {
            switch ($this->aspectRatio) {
                case 'square':
                    $classes->apply('aspect-square');
                    break;
                case 'landscape':
                    $classes->apply('aspect-4/3 @md:aspect-3/2');
                    break;
                case 'portrait':
                    $classes->apply('aspect-4/3');
                    break;
                case 'wide':
                    $classes->apply('aspect-1/1 @md:aspect-4/3 @xl:aspect-16/9');
                    break;
            }
        } else {
            $classes->apply('h-90');
        }

        return $classes->get();
    }

    /**
     * Get the view / contents that represent the component.
     *
     * @return \Illuminate\View\View|string
     */
    public function render()
    {
        return $this->view('components.content.image-card');
    }
}
