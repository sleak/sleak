<?php

namespace App\View\Components\Content;

use Roots\Acorn\View\Component;
use App\Integrations\FocalPointPicker\FocalPoint;
use App\PostTypes\Attachment;
use App\Utilities\AttributeFactory;
use App\Utilities\ClassFactory;
use App\Utilities\General;

class Image extends Component
{
    /**
     * Resolved attachment instance (cached to avoid multiple Attachment::find calls).
     *
     * @var \App\PostTypes\Attachment|null
     */
    protected $attachment = null;

    /**
     * Figure element HTML attributes (data-component, class).
     *
     * @var string
     */
    public string $figureAttributes = '';

    /**
     * The image markup (from wp_get_attachment_image or manual img tag).
     *
     * @var string
     */
    public $imageMarkup = '';

    /**
     * Whether the image is wrapped in a link.
     *
     * @var bool
     */
    public $hasLink = false;

    /**
     * Link attributes as HTML string.
     *
     * @var string
     */
    public $linkAttributes = '';

    /**
     * Aspect ratio wrapper classes.
     *
     * @var string|null
     */
    public $aspectRatioWrapperClasses = null;

    /**
     * Create the component instance.
     */
    public function __construct(
        /**
         * Attachment ID.
         *
         * @var int|null
         */
        public ?int $id = null,

        /**
         * Fallback URL for static/external images (when no id).
         *
         * @var string|null
         */
        public ?string $url = null,

        /**
         * Override alt text.
         *
         * @var string|null
         */
        public ?string $alt = null,

        /**
         * Override focal point: array ['x'=>0.5,'y'=>0.1] or string "50% 10%".
         *
         * @var array|string|null
         */
        public $focalPoint = null,

        /**
         * WordPress image size slug.
         *
         * @var string
         */
        public string $size = 'large',

        /**
         * Aspect ratio: square, landscape, portrait, wide, auto.
         *
         * @var string|null
         */
        public ?string $aspectRatio = null,

        /**
         * Loading: lazy or eager.
         *
         * @var string
         */
        public string $loading = 'lazy',

        /**
         * Object fit: cover, contain, etc.
         *
         * @var string
         */
        public string $objectFit = 'cover',

        /**
         * Additional CSS classes.
         *
         * @var string|null
         */
        public ?string $class = null,

        /**
         * Caption text.
         *
         * @var string|null
         */
        public ?string $caption = null,

        /**
         * Link: object/array with href, title, target, rel, download (same as Link/Button).
         *
         * @var mixed
         */
        public $link = null,

        /**
         * Figure wrapper class.
         *
         * @var string|null
         */
        public ?string $figureClass = null,

        /**
         * Whether to apply rounded corners (e.g. when is-style-rounded from core/image).
         *
         * @var bool
         */
        public bool $rounded = false,

        /**
         * Whether to show caption (from attachment or explicit caption prop).
         *
         * @var bool
         */
        public bool $showCaption = true,
    ) {
        $this->objectFit = $this->objectFit ?? 'cover';
        $this->link = $this->normalizeLink($this->link);
        $this->hasLink = $this->linkHasHref($this->link);
        $this->linkAttributes = $this->buildLinkAttributes($this->link);
        $this->imageMarkup = $this->buildImageMarkup();
        $this->figureAttributes = $this->buildFigureAttributes();
        $this->aspectRatioWrapperClasses = $this->buildAspectRatioWrapperClasses();
        $this->caption = $this->resolveCaption();
    }

    /**
     * Get the attachment (lazy-loaded, cached).
     *
     * @return \App\PostTypes\Attachment|null
     */
    protected function getAttachment(): ?Attachment
    {
        if ($this->id === null) {
            return null;
        }

        if ($this->attachment === null) {
            $this->attachment = Attachment::find($this->id);
        }

        return $this->attachment;
    }

    /**
     * Resolve caption: use explicit caption, or fall back to attachment caption when id is set.
     *
     * @return string|null
     */
    protected function resolveCaption(): ?string
    {
        if (!$this->showCaption) {
            return null;
        }

        if ($this->caption !== null && $this->caption !== '') {
            return $this->caption;
        }

        $attachment = $this->getAttachment();
        if ($attachment) {
            $caption = $attachment->caption();

            return $caption !== '' ? $caption : null;
        }

        return null;
    }

    /**
     * Normalize link to object format.
     *
     * @param mixed $link
     * @return object
     */
    protected function normalizeLink($link): object
    {
        if ($link === null || $link === false) {
            return (object) ['href' => false, 'title' => false, 'target' => false, 'rel' => false, 'download' => false];
        }

        if (is_string($link)) {
            return General::buildLink($link);
        }

        return (object) ($link ?: []);
    }

    /**
     * Check if link has href or url.
     *
     * @param object $link
     * @return bool
     */
    protected function linkHasHref(object $link): bool
    {
        return !empty($link->href) || !empty($link->url);
    }

    /**
     * Build link attributes for the <a> tag.
     *
     * @param object $link
     * @return string
     */
    protected function buildLinkAttributes(object $link): string
    {
        $attr = new AttributeFactory();
        $href = $link->href ?? $link->url ?? null;

        if ($href) {
            $attr->add('href', esc_url($href));
        }

        if (!empty($link->title)) {
            $attr->add('title', $link->title);
        }

        if (!empty($link->target)) {
            $attr->add('target', $link->target);
        }

        if (!empty($link->rel)) {
            $attr->add('rel', $link->rel);
        }

        if (!empty($link->download)) {
            $attr->add('download', $link->download);
        }

        if (!empty($link->class)) {
            $attr->add('class', $link->class);
        }

        $attachment = $this->getAttachment();
        if ($attachment) {
            $attr->add('aria-label', $attachment->alt());
        }

        return $attr->get() ?? '';
    }

    /**
     * Resolve object-position from focal point.
     *
     * @return string
     */
    protected function resolveObjectPosition(): string
    {
        if ($this->focalPoint !== null) {
            if (is_array($this->focalPoint)) {
                return FocalPoint::toCssPosition($this->focalPoint);
            }

            if (is_string($this->focalPoint) && $this->focalPoint !== '') {
                return $this->focalPoint;
            }
        }
        $attachment = $this->getAttachment();
        if ($attachment) {
            return $attachment->focalPointCss();
        }

        return '50% 50%';
    }

    /**
     * Build the image markup.
     *
     * @return string
     */
    protected function buildImageMarkup(): string
    {
        $objectPosition = $this->resolveObjectPosition();

        $attachment = $this->getAttachment();
        if ($attachment) {
            $classes = $this->buildImageClasses();

            $attr = [
                'class' => $classes,
                'alt' => $this->alt ?? $attachment->alt(),
                'loading' => $this->loading,
                'style' => 'object-position: ' . $objectPosition,
            ];

            return $attachment->imageElement($this->size, $attr);
        }

        if ($this->url !== null && $this->url !== '') {
            $classes = $this->buildImageClasses();
            $resolvedAlt = $this->alt ?? '';

            return sprintf(
                '<img src="%s" alt="%s" loading="%s" class="%s" style="object-fit: %s; object-position: %s" decoding="async" />',
                esc_url($this->url),
                esc_attr($resolvedAlt),
                esc_attr($this->loading),
                esc_attr($classes),
                esc_attr($this->objectFit),
                esc_attr($objectPosition)
            );
        }

        return '';
    }

    /**
     * Build image classes.
     *
     * @return string
     */
    protected function buildImageClasses(): string
    {
        $classes = new ClassFactory();
        $classes->apply('block w-full');

        if (!$this->class || !preg_match('/\bh-/', $this->class)) {
            $classes->apply('h-full');
        }
        
        $classes->apply('object-' . $this->objectFit);

        if ($this->rounded) {
            $classes->apply('rounded-xl');
        }

        if ($this->class) {
            $classes->add($this->class);
        }

        return $classes->get();
    }

    /**
     * Build aspect ratio wrapper classes (when used).
     *
     * Supports both preset names (square, landscape, portrait, wide, auto)
     * and raw Gutenberg values (1, 4/3, 3/4, 3/2, 2/3, 16/9, 9/16, auto).
     *
     * @return string|null
     */
    protected function buildAspectRatioWrapperClasses(): ?string
    {
        if (!$this->aspectRatio) {
            return null;
        }
        
        $classes = new ClassFactory();
        $classes->apply('w-full h-full overflow-hidden');

        $ratio = $this->aspectRatio;

        $map = [
            'auto' => 'aspect-auto',
            '1' => 'aspect-square',
            '4/3' => 'aspect-[4/3]',
            '3/4' => 'aspect-[3/4]',
            '3/2' => 'aspect-[3/2]',
            '2/3' => 'aspect-[2/3]',
            '2/1' => 'aspect-[2/1]',
            '16/9' => 'aspect-video',
            '9/16' => 'aspect-[9/16]',
        ];

        if (isset($map[$ratio])) {
            $classes->apply($map[$ratio]);

            return $classes->get();
        }

        return null;
    }

    /**
     * Build figure element attributes using AttributeFactory.
     *
     * @return string
     */
    protected function buildFigureAttributes(): string
    {
        $attr = new AttributeFactory();
        $attr->add('data-component', 'image');

        $classes = new ClassFactory();
        $classes->apply('space-y-2');

        if ($this->size === 'full') {
            $classes->apply('w-full h-full');
        }

        if ($this->figureClass) {
            $classes->add($this->figureClass);
        }

        $attr->add('class', $classes->get());

        return $attr->get() ?? '';
    }

    /**
     * @return \Illuminate\Contracts\View\View
     */
    public function render()
    {
        return $this->view('components.content.image');
    }
}