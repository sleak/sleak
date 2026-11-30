<?php

namespace App\View\Components\Ui\Link;

use App\PostTypes\Panels\Support;
use Sleak\Parity\View\Component as ParityComponent;
use Sleak\Parity\Component;
use Sleak\Parity\Node;

class Link extends ParityComponent
{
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
     * Whether gap/spacing for decorative arrows applies.
     *
     * @var bool
     */
    public bool $hasArrow = false;

    /**
     * Create the component instance.
     */
    public function __construct(
        /**
         * The root element (defaults from Parity meta).
         *
         * @var string|null
         */
        public $element = null,

        /**
         * The link size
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
         * Brand color: neutral, primary, secondary, success, warning, or danger.
         *
         * @var string|null
         */
        public $color = 'neutral',

        /**
         * The link URL and metadata
         *
         * @var mixed
         */
        public $link = [
            'href' => false,
            'title' => false,
            'target' => false,
            'rel' => false,
            'download' => false,
            'panel' => false,
        ],

        /**
         * Whether to underline the link.
         *
         * @var bool
         */
        public $underline = true,

        /**
         * Additional classes
         *
         * @var string|bool
         */
        public $class = false,
    ) {}

    /**
     * @return array<string, mixed>
     */
    public static function compose(): array
    {
        return Component::make('link', tag: 'a')
            ->linkable('link')
            ->classes('inline-flex items-center font-bold focus-visible:outline-2 focus-visible:outline-offset-2')
            ->classes('cursor-pointer')->when('element', 'button')
            ->match('color')
                ->case('primary')->classes('text-brand-primary-deep hover:text-brand-primary-darker !decoration-brand-primary hover:decoration-brand-primary-deep focus-visible:outline-brand-primary-deep')->end()
                ->case('secondary')->classes('text-brand-secondary-deep hover:text-brand-secondary-darker !decoration-brand-secondary hover:decoration-brand-secondary-deep focus-visible:outline-brand-secondary-deep')->end()
                ->case('success')->classes('text-brand-success-deep hover:text-brand-success-darker !decoration-brand-success hover:decoration-brand-success-deep focus-visible:outline-brand-success-deep')->end()
                ->case('warning')->classes('text-brand-warning-deep hover:text-brand-warning-darker !decoration-brand-warning hover:decoration-brand-warning-deep focus-visible:outline-brand-warning-deep')->end()
                ->case('danger')->classes('text-brand-error-deep hover:text-brand-error-darker !decoration-brand-error hover:decoration-brand-error-deep focus-visible:outline-brand-error-deep')->end()
                ->case('neutral')->classes('text-secondary hover:text-contrast !decoration-brand-primary hover:decoration-brand-primary-deep focus-visible:outline-accent')->end()
                ->end()
            ->match('underline')
                ->case(true)->classes('!underline underline-offset-3 decoration-1 hover:decoration-2 focus-visible:decoration-2 transition-all duration-200 hover:underline-offset-4')->end()
                ->case(false)->classes('')->end()
                ->end()
            ->match('size', 'hasArrow')
                ->case('xs', 'true')->classes('text-xs leading-5 gap-x-subtle')->end()
                ->case('xs', 'false')->classes('text-xs leading-5')->end()
                ->case('sm', 'true')->classes('text-sm leading-5 gap-x-compact')->end()
                ->case('sm', 'false')->classes('text-sm leading-5')->end()
                ->case('md', 'true')->classes('text-base leading-6 gap-x-compact')->end()
                ->case('md', 'false')->classes('text-base leading-6')->end()
                ->case('lg', 'true')->classes('text-lg leading-7 gap-x-compact')->end()
                ->case('lg', 'false')->classes('text-lg leading-7')->end()
                ->case('xl', 'true')->classes('text-xl leading-7 gap-x-compact')->end()
                ->case('xl', 'false')->classes('text-xl leading-7')->end()
                ->end()
            ->attr('href')->from('link.href')->cast('url')->end()
            ->attr('title')->from('link.title')->cast('string')->end()
            ->attr('target')->from('link.target')->cast('string')->end()
            ->attr('rel')->from('link.rel')->cast('string')->end()
            ->attr('download')->from('link.download')->cast('string')->end()
            ->attr('type', 'button')->when('element', 'button')->end()
            ->attr('@click')->from('link.panel')->cast('panelOpen')->end()
            ->attr('aria-haspopup')->from('link.ariaHaspopup')->cast('string')->end()
            ->attr('aria-controls')->from('link.ariaControls')->cast('string')->end()
            ->attr('data-arrow-left')->from('arrowLeft')->cast('bool')->end()
            ->attr('data-arrow-right')->from('arrowRight')->cast('bool')->end()
            ->children([
                Node::make('content')->fragment()->slot()->children([
                    Node::make('label')->fragment()->richText('label', __('Link text...', 'sleak'), []),
                ]),
            ])
            ->toSchema();
    }

    protected function prepare(): void
    {
        Support\Link::apply($this);
        $this->normalizeArrow();
        $this->hasArrow = $this->arrowLeft || $this->arrowRight;
    }

    protected function normalizeArrow(): void
    {
        $value = $this->arrow;

        if (is_string($value)) {
            $value = strtolower($value);
        }

        $this->arrowLeft = in_array($value, ['left'], true);
        $this->arrowRight = in_array($value, ['right', true], true);
    }
}
