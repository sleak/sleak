<?php

namespace App\View\Components\Content;

use Roots\Acorn\View\Component;
use App\Integrations\FocalPointPicker\FocalPoint;
use App\PostTypes\Attachment;
use Sleak\Support\AttributeFactory;
use Sleak\Support\ClassFactory;
use Sleak\Support\General;
use Sleak\Support\InlineStyleFactory;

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
     * Caption is rendered inside the image, bottom-left.
     *
     * @var bool
     */
    public bool $captionIsInsideLeft = false;

    /**
     * Caption is rendered inside the image, bottom-right.
     *
     * @var bool
     */
    public bool $captionIsInsideRight = false;

    /**
     * Figcaption attributes for inside-left / inside-right (empty when not used).
     *
     * @var string
     */
    public string $captionFigcaptionAttributes = '';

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
        public ?string $objectFit = 'cover',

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

         /**
         * Stretch image and figure with w-full / h-full (fill aspect or full-width layout).
         * False when explicit dimensions should win (e.g. core/image with custom width/height).
         *
         * @var bool
         */
        public bool $fillContainer = false,

        /**
         * Caption layout: null = below image; inside-left / inside-right = bottom corner over the image.
         *
         * @var string|null
         */
        public ?string $captionPosition = null,

        /**
         * Serialized <img> attributes from core/image (width, height, style, class).
         *
         * @var array<string, string|null>|null
         */
        public ?array $serializedImgAttrs = null,
    ) {
        $this->objectFit = $this->objectFit ?? 'cover';
        $this->link = $this->normalizeLink($this->link);
        $this->hasLink = $this->linkHasHref($this->link);
        $this->linkAttributes = $this->buildLinkAttributes($this->link);

        $this->imageMarkup = $this->buildImageMarkup();
        $this->caption = $this->resolveCaption();

        $normalizedCaptionPosition = $this->normalizedCaptionPosition();
        $this->captionIsInsideLeft = (bool) ($this->caption && $normalizedCaptionPosition === 'inside-left');
        $this->captionIsInsideRight = (bool) ($this->caption && $normalizedCaptionPosition === 'inside-right');
        $this->captionFigcaptionAttributes = $this->buildCaptionFigcaptionAttributes();
        $this->figureAttributes = $this->buildFigureAttributes();
    }

    /**
     * Normalize caption position; unknown values behave as below the image.
     *
     * @return string|null inside-left, inside-right, or null
     */
    protected function normalizedCaptionPosition(): ?string
    {
        if ($this->captionPosition === null || $this->captionPosition === '') {
            return null;
        }

        if (in_array($this->captionPosition, ['inside-left', 'inside-right'], true)) {
            return $this->captionPosition;
        }

        return null;
    }

    /**
     * Figcaption attributes for inside caption (class via ClassFactory).
     *
     * @return string
     */
    protected function buildCaptionFigcaptionAttributes(): string
    {
        if (!$this->caption || (!$this->captionIsInsideLeft && !$this->captionIsInsideRight)) {
            return '';
        }

        $classes = new ClassFactory();
        $classes->apply('absolute bottom-3 z-10 max-w-[min(85%,20rem)] rounded-default bg-scrim text-on-inverse px-3 py-2 text-caption');
        $classes->apply('[&_a]:text-on-inverse [&_a]:underline');

        if ($this->captionIsInsideLeft) {
            $classes->apply('left-3');
        } elseif ($this->captionIsInsideRight) {
            $classes->apply('right-3');
        }

        $attr = new AttributeFactory();
        $attr->add('class', $classes->get());

        return $attr->get() ?? '';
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
            $attr->add('href', esc_url_raw($href));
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
        $serializedAttrs = $this->buildSerializedImgAttributes();

        $attachment = $this->getAttachment();
        if ($attachment) {
            $classes = $this->buildImageClasses();

            $attr = array_merge($serializedAttrs, [
                'class' => $classes,
                'alt' => $this->alt ?? $attachment->alt(),
                'style' => $this->buildImageStyle($objectPosition),
            ], $this->loadingAttributes());

            return $attachment->imageElement($this->size, $attr);
        }

        if ($this->url !== null && $this->url !== '') {
            $classes = $this->buildImageClasses();
            $resolvedAlt = $this->alt ?? '';
            $style = $this->buildImageStyle($objectPosition, true);
            $widthAttr = isset($serializedAttrs['width'])
                ? sprintf(' width="%s"', esc_attr($serializedAttrs['width']))
                : '';
            $heightAttr = isset($serializedAttrs['height'])
                ? sprintf(' height="%s"', esc_attr($serializedAttrs['height']))
                : '';

            $priority = $this->loading === 'eager' ? ' fetchpriority="high"' : '';

            return sprintf(
                '<img src="%s" alt="%s" loading="%s" class="%s" style="%s"%s%s decoding="async"%s />',
                esc_url($this->url),
                esc_attr($resolvedAlt),
                esc_attr($this->loading),
                esc_attr($classes),
                esc_attr($style),
                $widthAttr,
                $heightAttr,
                $priority
            );
        }

        return '';
    }

    /**
     * @return array<string, string>
     */
    protected function loadingAttributes(): array
    {
        $attributes = [
            'loading' => $this->loading,
        ];

        if ($this->loading === 'eager') {
            $attributes['fetchpriority'] = 'high';
        }

        return $attributes;
    }

    /**
     * Build inline style for the <img>, including serialized core/image styles.
     *
     * @return string
     */
    protected function buildImageStyle(string $objectPosition, bool $includeObjectFit = false): string
    {
        $styles = new InlineStyleFactory();

        if ($includeObjectFit) {
            $styles->add('object-fit', $this->objectFit);
        }

        $styles->add('object-position', $objectPosition);

        $styleString = $styles->get() ?? '';

        $ser = $this->serializedImgAttrs ?? [];
        if (!empty($ser['style'])) {
            $serializedStyle = trim((string) $ser['style']);

            if ($serializedStyle !== '' && !str_ends_with($serializedStyle, ';')) {
                $serializedStyle .= ';';
            }

            $styleString = $styleString !== ''
                ? $styleString . ' ' . $serializedStyle
                : $serializedStyle;
        }

        return $styleString;
    }

    /**
     * Width/height HTML attributes from serialized core/image markup.
     *
     * @return array<string, string>
     */
    protected function buildSerializedImgAttributes(): array
    {
        $ser = $this->serializedImgAttrs ?? [];
        $attrs = [];

        foreach (['width', 'height'] as $key) {
            if (!empty($ser[$key])) {
                $attrs[$key] = (string) $ser[$key];
            }
        }

        return $attrs;
    }

    /**
     * Build image classes.
     *
     * @return string
     */
    protected function buildImageClasses(): string
    {
        $classes = new ClassFactory();

        $aspectLayoutApplied = $this->applyAspectRatioImageLayout($classes);

        if (!$aspectLayoutApplied) {
            if ($this->fillContainer) {
                $classes->apply('block w-full');

                if (!$this->class || !preg_match('/\bh-/', $this->class)) {
                    $classes->apply('h-full');
                }
            } else {
                $classes->apply('max-w-full');
            }
        }

        $classes->apply('object-' . $this->objectFit);

        if ($this->rounded) {
            $classes->apply('rounded-large');
        }

        if ($this->class) {
            $classes->add($this->class);
        }

        $ser = $this->serializedImgAttrs ?? [];

        if (!empty($ser['class'])) {
            $classes->add($ser['class']);
        }

        return $classes->get();
    }

    /**
     * Map aspect ratio attribute to a Tailwind aspect-* utility.
     *
     * Supports raw Gutenberg values (1, 4/3, 3/4, 3/2, 2/3, 16/9, 9/16, auto).
     *
     * @return string|null
     */
    protected function resolveAspectRatioTailwindClass(): ?string
    {
        if (!$this->aspectRatio) {
            return null;
        }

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

        return $map[$this->aspectRatio] ?? null;
    }

    /**
     * Apply aspect-ratio sizing on the image (same box model as the former wrapper div).
     *
     * @return bool Whether a mapped aspect ratio was applied.
     */
    protected function applyAspectRatioImageLayout(ClassFactory $classes): bool
    {
        $aspectUtility = $this->resolveAspectRatioTailwindClass();
        if ($aspectUtility === null) {
            return false;
        }

        $classes->apply('block');

        if ($this->fillContainer) {
            $classes->apply('w-full h-full overflow-hidden');
        } else {
            $classes->apply('w-full overflow-hidden max-w-full');
        }

        $classes->apply($aspectUtility);

        return true;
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
        $classes->apply('space-y-compact');

        if ($this->fillContainer) {
            $classes->apply('w-full h-full');
        }

        if ($this->captionPosition === 'inside-right') {
            $classes->apply('relative');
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
