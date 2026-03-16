<?php

namespace App\View\Components\Ui;

use App\Abstracts\BaseComponent;
use App\Dsl\Component;
use App\Dsl\Element;

class Button extends BaseComponent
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
            'download' => false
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
     * Compose component config (DSL configuration).
         *
     * @return array|null Component config array or null to use config file
         */
    public static function compose(): ?array
    {
        return Component::make('button')
            ->meta(
                element: 'button',
                slot: 'content',
            )
            
            ->link()
            
            ->baseClasses(
                'inline-flex items-center justify-center gap-x-1 cursor-pointer font-semibold leading-normal transition-colors duration-200 ' .
                'focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:underline focus-visible:underline-offset-4 ' .
                'no-underline hover:underline hover:underline-offset-4 contrast-more:ring-1 contrast-more:ring-black'
            )

            ->attribute('size')
                ->variant('xs', 'px-3 py-1.5 text-xs')
                ->variant('sm', 'px-4 py-2.5 text-sm')
                ->variant('md', 'px-6 py-3 text-sm')
                ->variant('lg', 'px-7 py-3.5 text-base')
                ->variant('xl', 'px-9 py-4 text-lg')
                ->end()

            ->attribute('arrow')
                ->variant('true', 'gap-x-2')
                ->end()

            ->attribute('pill')
                ->variant('true', 'rounded-full')
                ->variant('false', 'rounded-lg')
                ->end()

            ->matrix('themeColor', 'themeType')
                ->when('primary')
                    ->and('solid', 'bg-primary-500 border border-primary-500 text-white dark:text-black hover:bg-primary-600 focus-visible:outline-primary-600')
                    ->and('outline', 'border border-primary-500 text-primary-600 hover:bg-primary-50 focus-visible:outline-primary-600')
                ->when('secondary')
                    ->and('solid', 'bg-secondary-500 border border-secondary-500 text-white dark:text-black hover:bg-secondary-600 focus-visible:outline-secondary-600')
                    ->and('outline', 'border border-secondary-300 text-secondary-700 hover:bg-secondary-50 focus-visible:outline-secondary-600')
                ->when('success')
                    ->and('solid', 'bg-green-500 border border-green-500 text-white dark:text-black hover:bg-green-600 focus-visible:outline-green-600')
                    ->and('outline', 'border border-green-500 text-green-600 hover:bg-green-50 focus-visible:outline-green-600')
                ->when('danger')
                    ->and('solid', 'bg-red-500 border border-red-500 text-white dark:text-black hover:bg-red-500 focus-visible:outline-red-600')
                    ->and('outline', 'border border-red-500 text-red-600 hover:bg-red-50 focus-visible:outline-red-600')
                ->when('warning')
                    ->and('solid', 'bg-orange-500 border border-orange-500 text-white dark:text-black hover:bg-orange-600 focus-visible:outline-orange-600')
                    ->and('outline', 'border border-orange-500 text-orange-600 hover:bg-orange-50 focus-visible:outline-orange-600')
                ->when('current')
                    ->and('solid', 'bg-current-500 border border-current-500 text-white dark:text-black hover:bg-current-600 focus-visible:outline-current-600')
                    ->and('outline', 'border border-current-500 text-current-600 hover:bg-current-50 focus-visible:outline-current-600')
                ->when('default')
                    ->and('solid', 'bg-gray-900 border border-gray-900 text-white hover:bg-gray-700 focus-visible:outline-gray-600')
                    ->and('outline', 'border border-gray-800 text-gray-800 hover:bg-gray-100/50 dark:hover:bg-gray-900/20 focus-visible:outline-gray-600')
                ->end()

            ->dynamicAttribute('type', 'type', 'string')
            ->dynamicAttribute('href', 'link.href', 'string')
            ->dynamicAttribute('role', 'link.href', 'string', 'button')
            ->dynamicAttribute('title', 'link.title', 'string')
            ->dynamicAttribute('target', 'link.target', 'string')
            ->dynamicAttribute('rel', 'link.rel', 'string')
            ->dynamicAttribute('download', 'link.download', 'string')
            ->dynamicAttribute('data-arrow', 'arrow', 'bool')
            ->removeAttribute('type', 'link.href')
            ->removeAttribute('type', 'link.url')

            ->structure(
                Element::fragment('content')
                    ->children(
                        Element::fragment('iconSlot')
                            ->propSlot('icon'),
                        Element::fragment('label')
                            ->richText('label', __('Button text...', 'sleak'), []),
                    )
                    ->slot()
            )
            ->toConfigArray();
    }
}
