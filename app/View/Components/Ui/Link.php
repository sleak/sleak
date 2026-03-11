<?php

namespace App\View\Components\Ui;

use Roots\Acorn\View\Component;
use App\Utilities\ClassFactory;
use App\Utilities\AttributeFactory;
use App\Utilities\General;

class Link extends Component
{
    /**
     * Name.
     *
     * @var string
     */
    public $name = 'link';

    /**
     * Computed HTML attributes.
     *
     * @var array
     */
    public $attr = [];

    /**
     * Display arrow on the left side.
     *
     * @var bool
     */
    public bool $arrowLeft = false;

    /**
     * Display arrow on the right side.
     *
     * @var bool
     */
    public bool $arrowRight = false;

    /**
     * Create the component instance.
     */
    public function __construct(
        /**
         * The button element.
         *
         * @var string|null
         */
        public $element = 'a',

        /**
         * The button size
         *
         * @var string
         */
        public string $size = 'md',

        /**
         * The link arrow position (left, right, none)
         *
         * @var string|bool
         */
        public $arrow = false,

        /**
         * The link theme color.
         *
         * @var string
         */
        public string $themeColor = 'default',

        /**
         * The button link
         *
         * @var mixed
         */
        public $link = [
            'href' => false,
            'title' => false,
            'target' => false,
            'rel' => false,
            'download' => false,
        ],

        /**
         * Whether to underline the link.
         *
         * @var bool
         */
        public $underline = true,

        /**
         * The button class
         *
         * @var string|bool
         */
        public $class = false,
    ) {
        $this->normalisearrow();
        $this->attr = $this->buildAttributes();
    }

    protected function normalisearrow(): void
    {
        $value = $this->arrow;

        if (is_string($value)) {
            $value = strtolower($value);
        }

        $this->arrowLeft = in_array($value, ['left'], true);
        $this->arrowRight = in_array($value, ['right', true], true);
    }

    protected function buildAttributes(): array
    {
        $classes = new ClassFactory();

        $classes->apply('inline-flex items-center font-medium focus:outline-none focus-visible:outline-none');

        $customClass = is_string($this->class) ? $this->class : ($this->class ? (string) $this->class : '');
        $hasTextClass = $customClass && preg_match('/(^|\s)text-/', $customClass);
        $hasHoverTextClass = $customClass && preg_match('/(^|\s)hover:text-/', $customClass);
        $hasDecorationClass = $customClass && preg_match('/(^|\s)decoration-/', $customClass);
        $hasHoverDecorationClass = $customClass && preg_match('/(^|\s)hover:decoration-/', $customClass);

        $this->applyThemeColor(
            $classes,
            $hasTextClass,
            $hasHoverTextClass,
            $hasDecorationClass,
            $hasHoverDecorationClass
        );

        $hasarrow = $this->arrowLeft || $this->arrowRight;

        switch ($this->size) {
            case 'xs':
                $classes->apply('text-xs leading-5');
                if ($hasarrow) {
                    $classes->apply('gap-x-1');
                }
                break;
            case 'sm':
                $classes->apply('text-sm leading-5');
                if ($hasarrow) {
                    $classes->apply('gap-x-1.5');
                }
                break;
            case 'lg':
                $classes->apply('text-base leading-7');
                if ($hasarrow) {
                    $classes->apply('gap-x-2');
                }
                break;
            case 'xl':
                $classes->apply('text-lg leading-7');
                if ($hasarrow) {
                    $classes->apply('gap-x-2');
                }
                break;
            default:
                $classes->apply('leading-6');
                if ($hasarrow) {
                    $classes->apply('gap-x-1.5');
                }
                break;
        }

        if ($this->underline) {
            $classes->apply('!underline underline-offset-3 decoration-1 hover:decoration-2 focus-visible:decoration-2 transition-all duration-200 hover:underline-offset-4');
        }

        if ($this->class) {
            $classes->add($this->class);
        }

        $attr = new AttributeFactory();
        $attr->add('class', $classes->get());

        if (gettype($this->link) === 'string') {
            $this->link = General::buildLink($this->link);
        } else {
            $this->link = (object) ($this->link ?: []);
        }

        /** @var object $link */
        $link = $this->link;

        if (isset($link->href) && $link->href) {
            $attr->add('href', $link->href);
        }

        if (isset($link->url) && $link->url) {
            $attr->add('href', $link->url);
        }

        if (isset($link->title) && $link->title) {
            $attr->add('title', $link->title);
        }

        if (isset($link->target) && $link->target) {
            $attr->add('target', $link->target);
        }

        if (isset($link->rel) && $link->rel) {
            $attr->add('rel', $link->rel);
        }

        if (isset($link->download) && $link->download) {
            $attr->add('download', $link->download);
        }

        $attr->add('data-component', $this->name);

        if ($this->arrowLeft) {
            $attr->add('data-arrow-left', true);
        }

        if ($this->arrowRight) {
            $attr->add('data-arrow-right', true);
        }

        return $attr->toArray();
    }

    protected function applyThemeColor(
        ClassFactory $classes,
        bool $hasTextClass,
        bool $hasHoverTextClass,
        bool $hasDecorationClass,
        bool $hasHoverDecorationClass
    ): void {
        $theme = $this->themeColor ?: 'default';

        $palette = match ($theme) {
            'primary' => [
                'text' => 'text-primary-600',
                'hoverText' => 'hover:text-primary-700',
                'decoration' => '!decoration-primary-500',
                'hoverDecoration' => 'hover:decoration-primary-600',
            ],
            'secondary' => [
                'text' => 'text-secondary-600',
                'hoverText' => 'hover:text-secondary-700',
                'decoration' => '!decoration-secondary-500',
                'hoverDecoration' => 'hover:decoration-secondary-600',
            ],
            'success' => [
                'text' => 'text-green-600',
                'hoverText' => 'hover:text-green-700',
                'decoration' => '!decoration-green-500',
                'hoverDecoration' => 'hover:decoration-green-600',
            ],
            'warning' => [
                'text' => 'text-orange-600',
                'hoverText' => 'hover:text-orange-700',
                'decoration' => '!decoration-orange-500',
                'hoverDecoration' => 'hover:decoration-orange-600',
            ],
            'danger' => [
                'text' => 'text-red-600',
                'hoverText' => 'hover:text-red-700',
                'decoration' => '!decoration-red-500',
                'hoverDecoration' => 'hover:decoration-red-600',
            ],
            default => [
                'text' => 'text-gray-800',
                'hoverText' => 'hover:text-black',
                'decoration' => '!decoration-primary-500',
                'hoverDecoration' => 'hover:decoration-primary-600',
            ],
        };

        if (! $hasTextClass && $palette['text']) {
            $classes->apply($palette['text']);
        }

        if (! $hasHoverTextClass && $palette['hoverText']) {
            $classes->apply($palette['hoverText']);
        }

        if (! $hasDecorationClass && $palette['decoration']) {
            $classes->apply($palette['decoration']);
        }

        if (! $hasHoverDecorationClass && $palette['hoverDecoration']) {
            $classes->apply($palette['hoverDecoration']);
        }
    }

    public function render()
    {
        return $this->view('components.ui.link');
    }
}


