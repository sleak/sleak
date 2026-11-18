<?php

namespace App\View\Components\Content;

use Roots\Acorn\View\Component;
use App\PostTypes\Attachment;
use Sleak\Support\ClassFactory;
use Sleak\Support\AttributeFactory;

class ImageSlider extends Component
{
    /**
     * Name.
     *
     * @var string
     */
    public $name = 'image-slider';

    /**
     * The component computed html attributes.
     *
     * @var array
     */
    public $attr = [];

    /**
     * The aspect ratio wrapper classes.
     *
     * @var string
     */
    public $aspectRatioWrapperClasses = '';

    /**
     * The embla container classes.
     *
     * @var string
     */
    public $containerClasses = '';

    /**
     * The image element classes.
     *
     * @var string
     */
    public $imageClasses = '';

    /**
     * Aspect ratio for Image component (mapped from slider aspect ratio).
     *
     * @var string|null
     */
    public $imageAspectRatio = null;

    /**
     * Unique ID for this slider instance.
     *
     * @var string
     */
    public $uniqueId = '';

    /**
     * The processed embla options.
     *
     * @var array
     */
    public $emblaOptions = [];

    /**
     * Create the component instance.
     */
    public function __construct(
        /**
         * Array of image slides or attachment IDs.
         * - IDs: [1, 2, 3] – resolved via Attachment (focal point, alt, sizes).
         * - Slides: [['id' => int?, 'src' => string, 'full_src' => string, 'alt' => string], ...]
         *
         * @var array
         */
        public array $images = [],

        /**
         * The slide image aspect ratio: 'square', 'landscape', 'portrait', 'wide', 'auto', or null.
         * Matches ImageCard. Use 'auto' for natural image height.
         *
         * @var string|null
         */
        public $aspectRatio = 'auto',

        /**
         * Transition effect: 'slide' or 'fade'
         *
         * @var string
         */
        public string $effect = 'fade',

        /**
         * Show navigation arrows
         *
         * @var bool
         */
        public bool $showArrows = true,

        /**
         * Show progress indicator
         *
         * @var bool
         */
        public bool $showProgress = true,

        /**
         * Enable lightbox for click-to-enlarge
         *
         * @var bool
         */
        public bool $lightbox = true,

        /**
         * The slider class
         *
         * @var string|false
         */
        public $class = false,
    ) {
        $this->images = $this->normalizeImages($this->images);
        $this->uniqueId = 'image-slider-' . uniqid();

        if (count($this->images) <= 1) {
            $this->showArrows = false;
            $this->showProgress = false;
        }

        $this->emblaOptions = $this->buildEmblaOptions();
        $this->aspectRatioWrapperClasses = $this->buildAspectRatioWrapperClasses();
        $this->imageClasses = $this->buildImageClasses();
        $this->containerClasses = $this->buildContainerClasses();
        $this->attr = $this->buildAttributes();
        $this->imageAspectRatio = $this->mapAspectRatioForImageComponent();
    }

    /**
     * Normalize images input to slide format.
     * Accepts IDs (int or numeric string) or existing slide arrays.
     *
     * @param array $images
     * @return array
     */
    protected function normalizeImages(array $images): array
    {
        $slides = [];

        foreach ($images as $item) {
            if (is_numeric($item)) {
                $id = (int) $item;
                $attachment = Attachment::find($id);

                if (!$attachment || !$attachment->isImage()) {
                    continue;
                }

                $slides[] = [
                    'id' => $id,
                    'src' => $attachment->src('large'),
                    'full_src' => $attachment->src('full'),
                    'alt' => $attachment->alt(),
                ];
                continue;
            }

            if (is_array($item)) {
                $slide = array_merge([
                    'id' => null,
                    'src' => null,
                    'full_src' => null,
                    'alt' => '',
                ], $item);
                
                // Resolve from attachment when id is set but src/full_src missing
                if (!empty($slide['id']) && (empty($slide['src']) || empty($slide['full_src']))) {
                    $attachment = Attachment::find($slide['id']);
                    if ($attachment && $attachment->isImage()) {
                        $slide['src'] = $slide['src'] ?: $attachment->src('large');
                        $slide['full_src'] = $slide['full_src'] ?: $attachment->src('full');
                        $slide['alt'] = $slide['alt'] ?: $attachment->alt();
                    }
                }

                $slides[] = $slide;
            }
        }

        return $slides;
    }

    /**
     * Map slider aspect ratio to Image component format.
     *
     * @return string|null
     */
    protected function mapAspectRatioForImageComponent(): ?string
    {
        return match ($this->aspectRatio) {
            'square' => '1',
            'landscape' => '3/2',
            'portrait' => '3/4',
            'wide' => '16/9',
            'auto' => 'auto',
            default => '3/2',
        };
    }

    /**
     * Build Embla options.
     *
     * @return array
     */
    protected function buildEmblaOptions(): array
    {
        $options = [
            'loop' => true,
            'align' => 'start',
            'slidesToScroll' => 1,
        ];

        if ($this->effect === 'fade') {
            $options['containScroll'] = false;
        }

        return $options;
    }

    /**
     * Build the aspect ratio wrapper classes.
     * Matches ImageCard implementation.
     *
     * @return string
     */
    protected function buildAspectRatioWrapperClasses(): string
    {
        $classes = new ClassFactory();
        $classes->apply('w-full overflow-hidden');

        if ($this->aspectRatio === 'auto') {
            return $classes->get();
        }

        if ($this->aspectRatio) {
            switch ($this->aspectRatio) {
                case 'square':
                    $classes->apply('aspect-square');
                    break;
                case 'landscape':
                    $classes->apply('aspect-3/2');
                    break;
                case 'portrait':
                    $classes->apply('aspect-3/4');
                    break;
                case 'wide':
                    $classes->apply('aspect-16/9');
                    break;
            }
        } else {
            $classes->apply('h-90');
        }

        return $classes->get();
    }

    /**
     * Build the image element classes.
     * For 'auto': natural height. For fixed aspect: fill the wrapper.
     *
     * @return string
     */
    protected function buildImageClasses(): string
    {
        $classes = new ClassFactory();
        $classes->apply('w-full object-cover rounded-default border border-border-subtle');

        if ($this->aspectRatio === 'auto') {
            $classes->apply('h-auto');
        } else {
            $classes->apply('h-full');
        }

        return $classes->get();
    }

    /**
     * Build the embla container classes.
     * Uses items-start when aspect ratio is auto (for Auto Height plugin).
     *
     * @return string
     */
    protected function buildContainerClasses(): string
    {
        $classes = new ClassFactory();
        $classes->apply('flex -mx-2');

        if ($this->aspectRatio === 'auto') {
            $classes->apply('items-start');
        }

        return $classes->get();
    }

    /**
     * Build component attributes.
     *
     * @return array
     */
    public function buildAttributes(): array
    {
        $classes = new ClassFactory();

        $classes->apply('xl:overflow-x-clip');

        if ($this->class) {
            $classes->add($this->class);
        }

        $attr = new AttributeFactory();
        $attr->add('class', $classes->get());

        if ($this->name) {
            $attr->add('data-component', $this->name);
        }

        $attr->data('embla-options', $this->emblaOptions);
        $attr->data('embla-effect', $this->effect);
        $attr->data('embla-id', $this->uniqueId);
        $attr->data('show-arrows', $this->showArrows ? 'true' : 'false');
        $attr->data('show-progress', $this->showProgress ? 'true' : 'false');
        $attr->data('lightbox', $this->lightbox ? 'true' : 'false');
        $attr->data('aspect-ratio', $this->aspectRatio ?? '');

        return $attr->toArray();
    }

    /**
     * Get the view / contents that represent the component.
     *
     * @return \Illuminate\View\View|string
     */
    public function render()
    {
        return $this->view('components.content.image-slider');
    }
}
