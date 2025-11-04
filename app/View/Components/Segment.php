<?php

namespace App\View\Components\Organizers;

use Roots\Acorn\View\Component;
use Consid\Helpers\ClassFactory;
use Consid\Helpers\AttributeFactory;

use function App\Core\getImageSrcFromId;

class Segment extends Component
{
    /**
     * The segment default class.
     *
     * @var string
     */
    public $defaultClass = 'o-segment';

    /**
     * The segment element.
     *
     * @var string
     */
    public $element;

    /**
     * The segment theme color
     *
     * @var string
     */
    public $themeColor;

    /**
     * The segment size
     *
     * @var string
     */
    public $size;

    /**
     * The segment full height
     *
     * @var bool
     */
    public $fullHeight;

    /**
     * The segment full height respect header
     *
     * @var bool
     */
    public $fullHeightRespectHeader;

    /**
     * The segment justify
     *
     * @var string
     */
    public $justify;

    /**
     * The segment align
     *
     * @var string
     */
    public $align;

    /**
     * The segment background image
     *
     * @var string
     */
    public $backgroundImage;

    /**
     * The segment dark mode background image
     *
     * @var string
     */
    public $darkModeBackgroundImage;

    /**
     * The segment background position
     *
     * @var string
     */
    public $backgroundPosition;

    /**
     * The segment background size
     *
     * @var string
     */
    public $backgroundSize;

    /**
     * The segment background repeat
     *
     * @var string
     */
    public $backgroundRepeat;

    /**
     * The segment overlay
     *
     * @var string
     */
    public $overlay;

    /**
     * The segment content width
     *
     * @var string
     */
    public $contentWidth;

    /**
     * The segment vertical spacing
     *
     * @var int
     */
    public $verticalSpacing;

    /**
     * The segment no vertical spacing
     *
     * @var bool
     */
    public $noVerticalSpacing;

    /**
     * The segment min height
     *
     * @var string
     */
    public $minHeight;

    /**
     * The segment class
     *
     * @var string
     */
    public $class;

    /**
     * The segment style.
     *
     * @var string
     */
    public $style;

    /**
     * The segment custom attributes.
     *
     * @var array
     */
    public $atts;

    /**
     * The segment computed html attributes.
     *
     * @var array
     */
    public $attr;

    /**
     * The segment unique identifier
     *
     * @var string
     */
    public $segmentId;

    /**
     * Create the component instance.
     *
     * @return void
     */
    public function __construct(
        $element = 'section',
        $themeColor = false,
        $size = false,
        $fullHeight = false,
        $fullHeightRespectHeader = false,
        $justify = false,
        $align = false,
        $backgroundImage = false,
        $darkModeBackgroundImage = false,
        $backgroundPosition = false,
        $backgroundSize = 'cover',
        $backgroundRepeat = 'no-repeat',
        $overlay = false,
        $contentWidth = 'full',
        $verticalSpacing = 4,
        $noVerticalSpacing = false,
        $minHeight = false,
        $class = false,
        $style = false,
        $atts = false
    ) {
        $this->element = $element;
        $this->themeColor = $themeColor;
        $this->size = $size;
        $this->fullHeight = $fullHeight;
        $this->fullHeightRespectHeader = $fullHeightRespectHeader;
        $this->align = $align;
        $this->justify = $justify;
        $this->backgroundImage = $backgroundImage;
        $this->darkModeBackgroundImage = $darkModeBackgroundImage;
        $this->backgroundPosition = $backgroundPosition;
        $this->backgroundSize = $backgroundSize;
        $this->backgroundRepeat = $backgroundRepeat;
        $this->overlay = $overlay;
        $this->contentWidth = $contentWidth;
        $this->verticalSpacing = $verticalSpacing;
        $this->noVerticalSpacing = $noVerticalSpacing;
        $this->minHeight = $minHeight;
        $this->class = $class;
        $this->style = $style;
        $this->atts = $atts;
        $this->segmentId = 'segment-' . uniqid();

        // Computed attributes
        $this->attr = $this->buildAttributes();
    }

    public function buildAttributes()
    {
        $styles = [];

        if ($this->backgroundImage) {
            if (is_numeric($this->backgroundImage)) {
                $styles['--background-image-light'] = 'url(' . getImageSrcFromId($this->backgroundImage, 'full') . ')';
                $styles['background-image'] = 'var(--background-image-light)';
            } else {
                $styles['--background-image-light'] = 'url(' . $this->backgroundImage . ')';
                $styles['background-image'] = 'var(--background-image-light)';
            }

            if ($this->backgroundPosition) {
                $styles['background-position'] = $this->backgroundPosition;
            }

            if ($this->backgroundSize) {
                $styles['background-size'] = $this->backgroundSize;
            }

            if ($this->backgroundRepeat) {
                $styles['background-repeat'] = $this->backgroundRepeat;
            }
        }

        if ($this->darkModeBackgroundImage) {
            if (is_numeric($this->darkModeBackgroundImage)) {
                $styles['--background-image-dark'] = 'url(' . getImageSrcFromId($this->darkModeBackgroundImage, 'full') . ');';
            } else {
                $styles['--background-image-dark'] = 'url(' . $this->darkModeBackgroundImage . ');';
            }
        }

        $classes = new ClassFactory();
        $classes->add($this->defaultClass);

        if ($this->themeColor) {
            $classes->addModifier($this->defaultClass, 'theme', $this->themeColor);
        }

        if ($this->size !== null) {
            $classes->addModifier($this->defaultClass, 'size', $this->size);
        }

        if ($this->fullHeight) {
            $classes->addModifier($this->defaultClass, 'full-height', true);

            if ($this->fullHeightRespectHeader) {
                $classes->addModifier($this->defaultClass, 'respect-header', true);
            }
        }

        if ($this->justify) {
            $classes->addModifier($this->defaultClass, 'justify', $this->justify);
        }

        if ($this->align) {
            $classes->addModifier($this->defaultClass, 'align', $this->align);
        }

        if (!$this->noVerticalSpacing) {
            if ($this->verticalSpacing) {
                $classes->addUtility('vertical-spacing-' . $this->verticalSpacing);
            }
        }

        if ($this->minHeight) {
            if (isset($this->minHeight['default']) && $this->minHeight['default']) {
                $classes->addUtility('min-h-' . $this->minHeight['default']);
            }
            if (isset($this->minHeight['sm']) && $this->minHeight['sm']) {
                $classes->addUtility('min-h@sm-' . $this->minHeight['sm']);
            }
            if (isset($this->minHeight['md']) && $this->minHeight['md']) {
                $classes->addUtility('min-h@md-' . $this->minHeight['md']);
            }
            if (isset($this->minHeight['lg']) && $this->minHeight['lg']) {
                $classes->addUtility('min-h@lg-' . $this->minHeight['lg']);
            }
            if (isset($this->minHeight['xl']) && $this->minHeight['xl']) {
                $classes->addUtility('min-h@xl-' . $this->minHeight['xl']);
            }
        }

        if ($this->overlay) {
            $classes->addModifier($this->defaultClass, 'overlay', $this->overlay);
        }

        if ($this->contentWidth) {
            $classes->addModifier($this->defaultClass, 'content-width', $this->contentWidth);
        }

        if ($this->class) {
            $classes->add($this->class);
        }

        $attr = new AttributeFactory();
        $attr->add('class', $classes->get());
        $attr->add('data-segment-id', $this->segmentId);

        $style = '';

        if (!empty($styles)) {
            $style .= implode('; ', array_map(
                function ($v, $k) { return "$k: $v"; },
                $styles,
                array_keys($styles)
            ));
        }

        if ($this->style) {
            $style .= $this->style;
        }

        if ($style) {
            $attr->add('style', $style);
        }

        return $attr->toArray();
    }

    /**
     * Get the view / contents that represent the organizer.
     *
     * @return \Illuminate\View\View|string
     */
    public function render()
    {
        return $this->view('organizers.segment');
    }
}
