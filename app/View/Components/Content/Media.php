<?php

namespace App\View\Components\Content;

use App\Abstracts\BaseComponent;
use App\Dsl\Component;
use App\Dsl\Element;

class Media extends BaseComponent
{
    /**
     * Classes for the after (stretched link) slot wrapper.
     *
     * @var string
     */
    public $afterClasses = '';

    /**
     * Create the component instance.
     */
    public function __construct(
        /**
         * The media root element.
         *
         * @var string
         */
        public $element = 'div',

        /**
         * The media theme color
         *
         * @var string|null
         */
        public $themeColor = null,

        /**
         * Cross-axis alignment (top|center|bottom), same prop name as grid. False when unset until initialize.
         *
         * @var string|false|null
         */
        public $align = 'center',

        /**
         * The media size
         *
         * @var string
         */
        public $size = 'md',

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
         * When the card has a stretched link overlay (full-area link).
         *
         * @var bool
         */
        public $hasLink = false,

        /**
         * Optional semantic tone on the root. Null = no tone class.
         *
         * @var string|null
         */
        public ?string $tone = null,

        /**
         * Boxed layout: rounded container, padding, and background from theme color when set.
         *
         * @var bool
         */
        public bool $boxed = true,

        /**
         * The media class
         *
         * @var string|null
         */
        public $class = null,
    ) {
        parent::__construct(...func_get_args());
    }

    /**
     * {@inheritdoc}
     */
    protected function initialize(...$args): void
    {
        $this->boxed = $this->themeColor !== null && $this->themeColor !== '';
        $this->align = $this->align ?: 'center';
    }

    /**
     * Compose DSL config for Blade + Gutenberg.
     */
    public static function compose(): ?array
    {
        return Component::make('media')
            ->meta(
                element: 'div',
                slot: 'inner',
            )
            ->baseClasses('flex flex-row relative')

            ->attribute('tone')
                ->variant('primary', 'tone-primary')
                ->variant('secondary', 'tone-secondary')
                ->end()

            ->attribute('themeColor')
                ->variant('primary', 'bg-primary-100')
                ->variant('secondary', 'bg-secondary-100')
                ->variant('green', 'bg-green-100')
                ->variant('orange', 'bg-orange-100')
                ->variant('red', 'bg-red-100')
                ->variant('blue', 'bg-blue-100')
                ->variant('default', 'bg-gray-100')
                ->conditional('boxed', '==', true)
                ->end()

            ->attribute('size')
                ->variant('xs', 'p-2 md:p-4')
                ->variant('sm', 'p-3 md:p-5')
                ->variant('md', 'p-5 md:p-6')
                ->variant('lg', 'p-6 md:p-7')
                ->conditional('boxed', '==', true)
                ->end()

            ->attribute('size')
                ->variant('xs', 'gap-2 md:gap-4')
                ->variant('sm', 'gap-3 md:gap-5')
                ->variant('md', 'gap-5 md:gap-6')
                ->variant('lg', 'gap-6 md:gap-7')
                ->end()

            ->attribute('imageDirection')
                ->variant('right', 'flex-row-reverse')
                ->end()

            ->attribute('align')
                ->variant('top', 'items-start')
                ->variant('center', 'items-center')
                ->variant('bottom', 'items-end')
                ->end()

            ->attribute('stretch')
                ->variant('true', 'h-full')
                ->end()

            ->attribute('clickable')
                ->variant('true', 'transition-transform duration-200 ease-in-out hover:scale-102')
                ->end()

            ->attribute('hasLink')
                ->variant('true', 'group')
                ->end()

            ->when('boxed', 'items-stretch rounded-lg overflow-hidden focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary-500')

            ->structure(
                Element::div('imageWrap')
                    ->classes('flex-shrink-0 relative z-10')
                    ->attribute('size')
                        ->variant('xs', 'w-18 sm:w-19 md:w-20 lg:w-22')
                        ->variant('sm', 'w-18 sm:w-20 md:w-24 lg:w-28')
                        ->variant('md', 'w-22 sm:w-24 md:w-28 lg:w-36')
                        ->variant('lg', 'w-26 sm:w-28 md:w-40 lg:w-44')
                        ->end()
                    ->children(
                        Element::div('imageInner')
                            ->classes('w-full h-full rounded-lg overflow-hidden')
                            ->propSlot('image')
                    ),
                Element::div('body')
                    ->classes('flex-1 min-w-0 flex')
                    ->children(
                        Element::div('contentRow')
                            ->classes('flex w-full min-w-0 flex-row items-start')
                            ->attribute('boxed')
                                ->variant('true', 'gap-3')
                                ->end()
                            ->children(
                                Element::div('inner')
                                    ->classes('flex-1 space-y-2 space-nested-y-2')
                                    ->attribute('align')
                                        ->variant('top', 'self-start')
                                        ->variant('center', 'self-center')
                                        ->variant('bottom', 'self-end')
                                        ->conditional('boxed', 'equals', true)
                                        ->end()
                                    ->attribute('size')
                                        ->variant('xs', 'text-sm')
                                        ->variant('sm', 'text-sm')
                                        ->variant('md', '')
                                        ->variant('lg', 'text-lg')
                                        ->default('')
                                        ->end()
                                    ->attribute('hasLink')
                                        ->variant(
                                            'true',
                                            'pointer-events-none group-hover:[&_.wp-block-heading]:underline group-focus-within:[&_.wp-block-heading]:underline [&_.wp-block-heading]:underline-offset-3'
                                        )
                                        ->end()
                                    ->slot(),
                                Element::div('bodyTrail')
                                    ->classes('pointer-events-none shrink-0')
                                    ->attribute('boxed')
                                        ->variant('true', 'pt-1')
                                        ->end()
                                    ->attribute('align')
                                        ->variant('top', 'self-start')
                                        ->variant('center', 'self-center')
                                        ->variant('bottom', 'self-end')
                                        ->conditional('boxed', 'equals', true)
                                        ->end()
                                    ->propSlot('bodyTrail')
                            )
                    ),
                Element::div('after')
                    ->classes('absolute inset-0 z-20 pointer-events-none')
                    ->propSlot('after')
            )
            ->toConfigArray();
    }
}
