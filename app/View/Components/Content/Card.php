<?php

namespace App\View\Components\Content;

use Roots\Acorn\View\Component;
use Consid\Helpers\ClassFactory;
use Consid\Helpers\AttributeFactory;

class Card extends Component
{
    /**
     * Name.
     *
     * @var string
     */
    public $name = 'card';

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
    public $imageAspectRatioClasses = '';

    /**
     * The card header classes.
     *
     * @var string
     */
    public $headerClasses = '';

    /**
     * The card body classes.
     *
     * @var string
     */
    public $bodyClasses = '';

    /**
     * The card footer classes.
     *
     * @var string
     */
    public $footerClasses = '';

    /**
     * The card image wrapper classes.
     *
     * @var string
     */
    public $imageWrapperClasses = '';

    /**
     * The card after slot classes.
     *
     * @var string
     */
    public $afterClasses = '';

    /**
     * Create the component instance.
     */
    public function __construct(
        /**
         * The card theme color
         *
         * @var string
         */
        public $themeColor = null,

        /**
         * The card image aspect ratio
         *
         * @var string
         */
        public $imageAspectRatio = null,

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
         * The card class
         *
         * @var string
         */
        public $class = null,
    ) {
        $this->headerClasses = $this->buildHeaderClasses();
        $this->bodyClasses = $this->buildBodyClasses();
        $this->footerClasses = $this->buildFooterClasses();
        $this->imageWrapperClasses = $this->buildImageWrapperClasses();
        $this->afterClasses = $this->buildAfterClasses();
        $this->attr = $this->buildAttributes();
    }

    public function buildAttributes()
    {
        $classes = new ClassFactory();

        // Base card classes
        $classes->add('rounded-xl overflow-hidden relative');

        // Theme color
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
            }
        } else {
            $classes->add('bg-gray-100');
        }

        // Stretch
        if ($this->stretch) {
            $classes->add('h-full flex flex-col');
        }

        // Clickable - hover zoom effect
        if ($this->clickable) {
            $classes->add('transition-transform duration-200 ease-in-out hover:scale-102');
        }

        // Focus ring
        $classes->add('focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary-500');

        // Image aspect ratio
        if ($this->imageAspectRatio) {
            switch ($this->imageAspectRatio) {
                case 'square':
                    $this->imageAspectRatioClasses = 'aspect-square';
                    break;
                case 'landscape':
                    $this->imageAspectRatioClasses = 'aspect-video';
                    break;
                case 'portrait':
                    $this->imageAspectRatioClasses = 'aspect-[4/3]';
                    break;
                case 'wide':
                    $this->imageAspectRatioClasses = 'aspect-[21/9]';
                    break;
            }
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
     * Build the header classes.
     *
     * @return string
     */
    public function buildHeaderClasses()
    {
        $classes = new ClassFactory();
        $classes->add('px-6 py-4 border-b border-gray-200 relative z-10');
        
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
        $classes->add('px-6');
        $classes->add('py-4');

        if ($this->stretch) {
            $classes->add('flex-1');
        }

        return $classes->get();
    }

    /**
     * Build the footer classes.
     *
     * @return string
     */
    public function buildFooterClasses()
    {
        $classes = new ClassFactory();
        $classes->add('px-6 py-4 border-t border-gray-200');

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
        $classes->add('w-full overflow-hidden relative z-10');

        if ($this->imageAspectRatioClasses) {
            $classes->add($this->imageAspectRatioClasses);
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
        return $this->view('components.content.card');
    }
}

