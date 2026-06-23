<?php

namespace App\View\Components\Ui;

use Sprout\View\Component as SproutComponent;
use Sprout\Component;
use Sprout\Node;

class Button extends SproutComponent
{
    /**
     * Create the component instance.
     */
    public function __construct(
        /**
         * The button element.
         *
         * @var string|null
         */
        public $element = null,

        /**
         * The button theme type.
         *
         * @var string
         */
        public $themeType = 'solid',

        /**
         * The button theme color
         *
         * @var string
         */
        public $themeColor = 'default',

        /**
         * The button size
         *
         * @var string
         */
        public $size = 'md',

        /**
         * The button arrow
         *
         * @var string|bool
         */
        public $arrow = false,

        /**
         * The button pill
         *
         * @var bool
         */
        public $pill = false,

        /**
         * The button type
         *
         * @var string
         */
        public $type = false,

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
         * The button class
         *
         * @var string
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
        return Component::make('button', tag: 'button')
            ->slot('content')
            ->linkable('link')
            ->classes(
                'inline-flex items-center justify-center gap-x-1 cursor-pointer font-semibold leading-normal transition-colors duration-200 ' .
                'focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:underline focus-visible:underline-offset-4 ' .
                'no-underline hover:underline hover:underline-offset-4 contrast-more:ring-1 contrast-more:ring-black'
            )
            ->match('size')
                ->case('xs')->classes('px-3 py-1.5 text-xs')->end()
                ->case('sm')->classes('px-4 py-2.5 text-sm')->end()
                ->case('md')->classes('px-6 py-3 text-sm')->end()
                ->case('lg')->classes('px-7 py-3.5 text-base')->end()
                ->case('xl')->classes('px-9 py-4 text-lg')->end()
                ->end()
            ->classes('gap-x-2')->when('arrow', true)
            ->match('pill')
                ->case(true)->classes('rounded-full')->end()
                ->case(false)->classes('rounded-lg')->end()
                ->end()
            ->match('themeColor', 'themeType')
                ->case('primary', 'solid')->classes('bg-primary-500 border border-primary-500 text-white dark:text-black hover:bg-primary-600 focus-visible:outline-primary-600')->end()
                ->case('primary', 'outline')->classes('border border-primary-500 text-primary-600 hover:bg-primary-50 focus-visible:outline-primary-600')->end()
                ->case('secondary', 'solid')->classes('bg-secondary-500 border border-secondary-500 text-white dark:text-black hover:bg-secondary-600 focus-visible:outline-secondary-600')->end()
                ->case('secondary', 'outline')->classes('border border-secondary-300 text-secondary-700 hover:bg-secondary-50 focus-visible:outline-secondary-600')->end()
                ->case('success', 'solid')->classes('bg-green-500 border border-green-500 text-white dark:text-black hover:bg-green-600 focus-visible:outline-green-600')->end()
                ->case('success', 'outline')->classes('border border-green-500 text-green-600 hover:bg-green-50 focus-visible:outline-green-600')->end()
                ->case('danger', 'solid')->classes('bg-red-500 border border-red-500 text-white dark:text-black hover:bg-red-500 focus-visible:outline-red-600')->end()
                ->case('danger', 'outline')->classes('border border-red-500 text-red-600 hover:bg-red-50 focus-visible:outline-red-600')->end()
                ->case('warning', 'solid')->classes('bg-orange-500 border border-orange-500 text-white dark:text-black hover:bg-orange-600 focus-visible:outline-orange-600')->end()
                ->case('warning', 'outline')->classes('border border-orange-500 text-orange-600 hover:bg-orange-50 focus-visible:outline-orange-600')->end()
                ->case('current', 'solid')->classes('bg-current-500 border border-current-500 text-white dark:text-black hover:bg-current-600 focus-visible:outline-current-600')->end()
                ->case('current', 'outline')->classes('border border-current-500 text-current-600 hover:bg-current-50 focus-visible:outline-current-600')->end()
                ->case('default', 'solid')->classes('bg-gray-900 border border-gray-900 text-white hover:bg-gray-700 focus-visible:outline-gray-600')->end()
                ->case('default', 'outline')->classes('border border-gray-800 text-gray-800 hover:bg-gray-100/50 dark:hover:bg-gray-900/20 focus-visible:outline-gray-600')->end()
                ->end()
            ->attr('type')->from('type')->cast('string')->unless('link.href')->end()
            ->attr('href')->from('link.href')->cast('string')->end()
            ->attr('title')->from('link.title')->cast('string')->end()
            ->attr('target')->from('link.target')->cast('string')->end()
            ->attr('rel')->from('link.rel')->cast('string')->end()
            ->attr('download')->from('link.download')->cast('string')->end()
            ->attr('data-arrow')->from('arrow')->cast('bool')->end()
            ->children([
                Node::make('content')->fragment()->holdsDefaultSlot()->children([
                    Node::make('iconSlot')->fragment()->holdsNamedSlot('icon'),
                    Node::make('label')->fragment()->richText('label', __('Button text...', 'sleak'), []),
                ]),
            ])
            ->toSchema();
    }
}
