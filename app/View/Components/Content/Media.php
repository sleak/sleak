<?php

namespace App\View\Components\Content;

use Sprout\View\Component as SproutComponent;
use Sprout\Component;
use Sprout\Node;

class Media extends SproutComponent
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
     * @return array<string, mixed>
     */
    public static function schema(): array
    {
        return Component::make('media', tag: 'div')
            ->slot('inner')
            ->classes('flex flex-row relative')
            ->match('themeColor')
                ->onlyWhen('boxed', true)
                ->case('primary')->classes('bg-primary-100')->end()
                ->case('secondary')->classes('bg-secondary-100')->end()
                ->case('green')->classes('bg-green-100')->end()
                ->case('orange')->classes('bg-orange-100')->end()
                ->case('red')->classes('bg-red-100')->end()
                ->case('blue')->classes('bg-blue-100')->end()
                ->case('default')->classes('bg-gray-100')->end()
                ->end()
            ->match('size')
                ->onlyWhen('boxed', true)
                ->case('xs')->classes('p-2 md:p-4')->end()
                ->case('sm')->classes('p-3 md:p-5')->end()
                ->case('md')->classes('p-5 md:p-6')->end()
                ->case('lg')->classes('p-6 md:p-7')->end()
                ->end()
            ->match('size')
                ->case('xs')->classes('gap-2 md:gap-4')->end()
                ->case('sm')->classes('gap-3 md:gap-5')->end()
                ->case('md')->classes('gap-5 md:gap-6')->end()
                ->case('lg')->classes('gap-6 md:gap-7')->end()
                ->end()
            ->match('imageDirection')
                ->case('right')->classes('flex-row-reverse')->end()
                ->end()
            ->match('align')
                ->case('top')->classes('items-start')->end()
                ->case('center')->classes('items-center')->end()
                ->case('bottom')->classes('items-end')->end()
                ->end()
            ->match('stretch')
                ->case(true)->classes('h-full')->end()
                ->end()
            ->match('clickable')
                ->case(true)->classes('transition-transform duration-200 ease-in-out hover:scale-102')->end()
                ->end()
            ->match('hasLink')
                ->case(true)->classes('group')->end()
                ->end()
            ->classes('items-stretch rounded-lg overflow-hidden focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary-500')->when('boxed')
            ->children([
                Node::make('imageWrap', tag: 'div')
                    ->classes('flex-shrink-0 relative z-10')
                    ->match('size')
                        ->case('xs')->classes('w-18 sm:w-19 md:w-20 lg:w-22')->end()
                        ->case('sm')->classes('w-18 sm:w-20 md:w-24 lg:w-28')->end()
                        ->case('md')->classes('w-22 sm:w-24 md:w-28 lg:w-36')->end()
                        ->case('lg')->classes('w-26 sm:w-28 md:w-40 lg:w-44')->end()
                        ->end()
                    ->children([
                        Node::make('imageInner', tag: 'div')
                            ->classes('w-full h-full rounded-lg overflow-hidden')
                            ->holdsNamedSlot('image'),
                    ]),
                Node::make('body', tag: 'div')
                    ->classes('flex-1 min-w-0 flex')
                    ->children([
                        Node::make('contentRow', tag: 'div')
                            ->classes('flex w-full min-w-0 flex-row items-start')
                            ->match('boxed')
                                ->case(true)->classes('gap-3')->end()
                                ->end()
                            ->children([
                                Node::make('inner', tag: 'div')
                                    ->classes('flex-1 space-y-2 space-nested-y-2')
                                    ->match('align')
                                        ->onlyWhen('boxed', true)
                                        ->case('top')->classes('self-start')->end()
                                        ->case('center')->classes('self-center')->end()
                                        ->case('bottom')->classes('self-end')->end()
                                        ->end()
                                    ->match('size')
                                        ->case('xs')->classes('text-sm')->end()
                                        ->case('sm')->classes('text-sm')->end()
                                        ->case('md')->classes('')->end()
                                        ->case('lg')->classes('text-lg')->end()
                                        ->default()->classes('')->end()
                                        ->end()
                                    ->match('hasLink')
                                        ->case(true)->classes(
                                            'pointer-events-none group-hover:[&_.wp-block-heading]:underline group-focus-within:[&_.wp-block-heading]:underline [&_.wp-block-heading]:underline-offset-3'
                                        )->end()
                                        ->end()
                                    ->holdsDefaultSlot(),
                                Node::make('bodyTrail', tag: 'div')
                                    ->classes('pointer-events-none shrink-0')
                                    ->match('boxed')
                                        ->case(true)->classes('pt-1')->end()
                                        ->end()
                                    ->match('align')
                                        ->onlyWhen('boxed', true)
                                        ->case('top')->classes('self-start')->end()
                                        ->case('center')->classes('self-center')->end()
                                        ->case('bottom')->classes('self-end')->end()
                                        ->end()
                                    ->holdsNamedSlot('bodyTrail'),
                            ]),
                    ]),
                Node::make('after', tag: 'div')
                    ->classes('absolute inset-0 z-20 pointer-events-none')
                    ->holdsNamedSlot('after'),
            ])
            ->toSchema();
    }
}
