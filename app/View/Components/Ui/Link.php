<?php

namespace App\View\Components\Ui;

use Sprout\View\Component as SproutComponent;
use Sprout\Component;
use Sprout\Node;

class Link extends SproutComponent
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
         * The root element (defaults from Sprout meta).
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
         * The link theme color.
         *
         * @var string|null
         */
        public $themeColor = 'default',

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
    ) {
        parent::__construct(...func_get_args());
    }

    /**
     * @return array<string, mixed>
     */
    public static function schema(): array
    {
        return Component::make('link', tag: 'a')
            ->slot('content')
            ->linkable('link')
            ->classes('inline-flex items-center font-bold focus:outline-none focus-visible:outline-none')
            ->match('themeColor')
                ->case('primary')->classes('text-primary-600 hover:text-primary-700 !decoration-primary-500 hover:decoration-primary-600')->end()
                ->case('secondary')->classes('text-secondary-600 hover:text-secondary-700 !decoration-secondary-500 hover:decoration-secondary-600')->end()
                ->case('success')->classes('text-green-600 hover:text-green-700 !decoration-green-500 hover:decoration-green-600')->end()
                ->case('warning')->classes('text-orange-600 hover:text-orange-700 !decoration-orange-500 hover:decoration-orange-600')->end()
                ->case('danger')->classes('text-red-600 hover:text-red-700 !decoration-red-500 hover:decoration-red-600')->end()
                ->case('default')->classes('text-gray-800 hover:text-black !decoration-primary-500 hover:decoration-primary-600')->end()
                ->end()
            ->match('underline')
                ->case(true)->classes('!underline underline-offset-3 decoration-1 hover:decoration-2 focus-visible:decoration-2 transition-all duration-200 hover:underline-offset-4')->end()
                ->case(false)->classes('')->end()
                ->end()
            ->match('size', 'hasArrow')
                ->case('xs', 'true')->classes('text-xs leading-5 gap-x-1')->end()
                ->case('xs', 'false')->classes('text-xs leading-5')->end()
                ->case('sm', 'true')->classes('text-sm leading-5 gap-x-1.5')->end()
                ->case('sm', 'false')->classes('text-sm leading-5')->end()
                ->case('md', 'true')->classes('text-base leading-6 gap-x-1.5')->end()
                ->case('md', 'false')->classes('text-baseleading-6')->end()
                ->case('lg', 'true')->classes('text-lg leading-7 gap-x-2')->end()
                ->case('lg', 'false')->classes('text-lg leading-7')->end()
                ->case('xl', 'true')->classes('text-xl leading-7 gap-x-2')->end()
                ->case('xl', 'false')->classes('text-xl leading-7')->end()
                ->end()
            ->attr('href')->from('link.href')->cast('string')->end()
            ->attr('title')->from('link.title')->cast('string')->end()
            ->attr('target')->from('link.target')->cast('string')->end()
            ->attr('rel')->from('link.rel')->cast('string')->end()
            ->attr('download')->from('link.download')->cast('string')->end()
            ->attr('data-arrow-left')->from('arrowLeft')->cast('bool')->end()
            ->attr('data-arrow-right')->from('arrowRight')->cast('bool')->end()
            ->children([
                Node::make('content')->fragment()->holdsDefaultSlot()->children([
                    Node::make('label')->fragment()->richText('label', __('Link text...', 'sleak'), []),
                ]),
            ])
            ->toSchema();
    }

    /**
     * {@inheritdoc}
     */
    protected function initialize(...$args): void
    {
        parent::initialize(...$args);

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
