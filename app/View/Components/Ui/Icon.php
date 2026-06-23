<?php

namespace App\View\Components\Ui;

use Sprout\View\Component as SproutComponent;
use Sprout\Component;
use Sprout\Node;

class Icon extends SproutComponent
{
    /**
     * Create the component instance.
     */
    public function __construct(
        /**
         * The icon size.
         *
         * @var string
         */
        public $size = 'md',

        /**
         * The icon cursor style.
         *
         * @var string|false
         */
        public $cursor = false,

        /**
         * The icon element.
         *
         * @var string|null
         */
        public $element = null,

        /**
         * The icon type.
         *
         * @var string
         */
        public $type = 'default',

        /**
         * The icon theme color.
         *
         * @var string
         */
        public $theme = 'default',

        /**
         * The icon pill style.
         *
         * @var bool
         */
        public bool $pill = false,

        /**
         * The icon link.
         *
         * @var mixed
         */
        public $link = [
            'href' => false,
            'title' => false,
            'ariaLabel' => false,
            'target' => false,
            'rel' => false,
            'download' => false
        ],

        /**
         * The icon class.
         *
         * @var string|false
         */
        public $class = false,

        /**
         * The icon style.
         *
         * @var string|null
         */
        public $style = null,

        /**
         * Whether the icon is interactive (button or link).
         *
         * @var bool
         */
        public $isInteractive = false,
    ) {
        parent::__construct(...func_get_args());
    }

    /**
     * @return array<string, mixed>
     */
    public static function schema(): array
    {
        return Component::make('icon', tag: 'div')
            ->slot('content')
            ->linkable('link')
            ->classes(
                'inline-flex items-center justify-center relative ' .
                'focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:underline focus-visible:underline-offset-4 ' .
                'contrast-more:ring-1 contrast-more:ring-black'
            )
            ->match('cursor')
                ->case('pointer')->classes('cursor-pointer')->end()
                ->case('not-allowed')->classes('cursor-not-allowed')->end()
                ->case('wait')->classes('cursor-wait')->end()
                ->case('grab')->classes('cursor-grab')->end()
                ->case('grabbing')->classes('cursor-grabbing')->end()
                ->end()
            ->match('type', 'size')
                ->case('boxed', '2xs')->classes('p-1.5')->end()
                ->case('boxed', 'xs')->classes('p-2')->end()
                ->case('boxed', 'sm')->classes('p-2.5')->end()
                ->case('boxed', 'md')->classes('p-3')->end()
                ->case('boxed', 'lg')->classes('p-4')->end()
                ->case('boxed', 'xl')->classes('p-7')->end()
                ->case('boxed-outline', '2xs')->classes('p-1')->end()
                ->case('boxed-outline', 'xs')->classes('p-2')->end()
                ->case('boxed-outline', 'sm')->classes('p-2.5')->end()
                ->case('boxed-outline', 'md')->classes('p-3')->end()
                ->case('boxed-outline', 'lg')->classes('p-4')->end()
                ->case('boxed-outline', 'xl')->classes('p-7')->end()
                ->end()
            ->match('pill')
                ->case(true)->classes('rounded-full')->end()
                ->case(false)->classes('rounded-lg')->end()
                ->end()
            ->match('type', 'theme')
                ->case('boxed', 'primary')->classes('bg-primary-100 text-primary-700 fill-primary-700 focus-visible:outline-primary-600')->end()
                ->case('boxed', 'secondary')->classes('bg-secondary-100 text-secondary-700 fill-secondary-700 focus-visible:outline-secondary-600')->end()
                ->case('boxed', 'success')->classes('bg-green-100 text-green-700 fill-green-700 focus-visible:ring-green-500')->end()
                ->case('boxed', 'warning')->classes('bg-orange-100 text-orange-700 fill-orange-700 focus-visible:outline-orange-600')->end()
                ->case('boxed', 'danger')->classes('bg-red-100 text-red-700 fill-red-700 focus-visible:outline-red-600')->end()
                ->case('boxed', 'default')->classes('bg-gray-100 text-gray-900 fill-gray-900 focus-visible:outline-gray-700')->end()
                ->case('boxed', 'white')->classes('bg-white text-gray-900 fill-gray-900 focus-visible:outline-gray-600')->end()
                ->case('boxed-outline', 'default')->classes('border-2 border-black bg-transparent text-black fill-black focus-visible:ring-black ring-offset-white contrast-more:ring-2 contrast-more:ring-black')->end()
                ->case('default', 'primary')->classes('text-primary-800 fill-primary-500 focus-visible:outline-primary-600')->end()
                ->case('default', 'secondary')->classes('text-secondary-800 fill-secondary-500 focus-visible:outline-secondary-600')->end()
                ->case('default', 'success')->classes('text-green-800 fill-green-500 focus-visible:outline-green-600')->end()
                ->case('default', 'warning')->classes('text-orange-800 fill-orange-500 focus-visible:outline-orange-600')->end()
                ->case('default', 'danger')->classes('text-red-800 fill-red-500 focus-visible:outline-red-600')->end()
                ->case('default', 'default')->classes('text-current fill-current focus-visible:outline-gray-700')->end()
                ->end()
            ->attr('href')->from('link.href')->cast('string')->end()
            ->attr('title')->from('link.title')->cast('string')->end()
            ->attr('aria-label')->from('link.ariaLabel')->cast('string')->end()
            ->attr('target')->from('link.target')->cast('string')->end()
            ->attr('rel')->from('link.rel')->cast('string')->end()
            ->attr('download')->from('link.download')->cast('string')->end()
            ->classes('transition-colors transition-transform duration-200 hover:scale-105 hover:underline hover:underline-offset-4 cursor-pointer')->when('isInteractive')
            ->children([
                Node::make('wrapper', tag: 'span')
                    ->match('size')
                        ->case('3xs')->classes('size-4')->end()
                        ->case('2xs')->classes('size-4.5')->end()
                        ->case('xs')->classes('size-5')->end()
                        ->case('sm')->classes('size-6')->end()
                        ->case('md')->classes('size-7')->end()
                        ->case('lg')->classes('size-10')->end()
                        ->case('xl')->classes('size-14')->end()
                        ->end()
                    ->classes('flex items-center justify-center [&>svg]:w-full [&>svg]:h-full')
                    ->children([
                        Node::make('content')->fragment()->holdsDefaultSlot(),
                    ]),
                Node::make('badge', tag: 'div')
                    ->classes('absolute -top-2 -right-2 z-10 leading-0')
                    ->holdsNamedSlot('badge'),
            ])
            ->toSchema();
    }

    /**
     * Initialize the component.
     *
     * @param mixed ...$args
     * @return void
     */
    protected function initialize(...$args): void
    {
        parent::initialize(...$args);

        $this->isInteractive = $this->element === 'button' || $this->element === 'a';
    }
}
