<?php

namespace App\View\Components\Ui;

use App\Abstracts\BaseComponent;
use App\Dsl\Component;
use App\Dsl\Element;

class Icon extends BaseComponent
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
         * @var string
         */
        public $pill = 'false',

        /**
         * The icon link.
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
     * Compose component config (DSL configuration).
     * 
     * @return array|null Component config array or null to use config file
     */
    public static function compose(): ?array
    {
        return Component::make('icon')
            ->meta(
                element: 'div',
                slot: 'content',
            )
            
            ->link()
            
            ->baseClasses('inline-flex items-center justify-center relative')
            
            // Cursor attribute (manual cursor still supported)
            ->attribute('cursor')
                ->variant('pointer', 'cursor-pointer')
                ->variant('not-allowed', 'cursor-not-allowed')
                ->variant('wait', 'cursor-wait')
                ->variant('grab', 'cursor-grab')
                ->variant('grabbing', 'cursor-grabbing')
                ->end()
            
            // Type x Size matrix for padding (boxed and boxed-outline get padding)
            ->matrix('type', 'size')
                ->when('boxed')
                    ->and('2xs', 'p-1.5')
                    ->and('xs', 'p-2')
                    ->and('sm', 'p-2.5')
                    ->and('md', 'p-3')
                    ->and('lg', 'p-4')
                    ->and('xl', 'p-7')
                ->when('boxed-outline')
                    ->and('2xs', 'p-1')
                    ->and('xs', 'p-2')
                    ->and('sm', 'p-2.5')
                    ->and('md', 'p-3')
                    ->and('lg', 'p-4')
                    ->and('xl', 'p-7')
                ->end()
            
            // Pill attribute (rounded corners)
            ->attribute('pill')
                ->variant('true', 'rounded-full')
                ->variant('false', 'rounded-lg')
                ->end()
            
            // Type x Theme matrix for colors
            ->matrix('type', 'theme')
                ->when('boxed')
                    ->and('primary', 'bg-primary-100 text-primary-700 fill-primary-700 focus-visible:ring-primary-500 contrast-more:ring-1 contrast-more:ring-black')
                    ->and('secondary', 'bg-secondary-100 text-secondary-700 fill-secondary-700 focus-visible:ring-secondary-500 contrast-more:ring-1 contrast-more:ring-black')
                    ->and('success', 'bg-green-100 text-green-700 fill-green-700 focus-visible:ring-green-500 contrast-more:ring-1 contrast-more:ring-black')
                    ->and('warning', 'bg-orange-100 text-orange-700 fill-orange-700 focus-visible:ring-orange-500 contrast-more:ring-1 contrast-more:ring-black')
                    ->and('danger', 'bg-red-100 text-red-700 fill-red-700 focus-visible:ring-red-500 contrast-more:ring-1 contrast-more:ring-black')
                    ->and('default', 'bg-gray-100 text-gray-900 fill-gray-900 focus-visible:ring-gray-500 contrast-more:ring-1 contrast-more:ring-black')
                    ->and('white', 'bg-white text-gray-900 fill-gray-900 focus-visible:ring-gray-500 contrast-more:ring-1 contrast-more:ring-black')
                ->when('boxed-outline')
                    ->and('default', 'border-2 border-black bg-transparent text-black fill-black focus-visible:ring-black ring-offset-white contrast-more:ring-2 contrast-more:ring-black')
                ->when('default')
                    ->and('primary', 'text-primary-800 fill-primary-500')
                    ->and('secondary', 'text-secondary-800 fill-secondary-500')
                    ->and('success', 'text-green-800 fill-green-500')
                    ->and('warning', 'text-orange-800 fill-orange-500')
                    ->and('danger', 'text-red-800 fill-red-500')
                    ->and('default', 'text-current fill-current')
                ->end()
            
            // Dynamic attributes for link
            ->dynamicAttribute('href', 'link.href', 'string')
            ->dynamicAttribute('title', 'link.title', 'string')
            ->dynamicAttribute('target', 'link.target', 'string')
            ->dynamicAttribute('rel', 'link.rel', 'string')
            ->dynamicAttribute('download', 'link.download', 'string')

            // Interactive classes when link exists OR element is explicitly button/a
            ->when('isInteractive', 'transition-transform duration-200 hover:scale-105 focus-visible:outline-none focus-visible:ring-1 focus-visible:ring-offset-2 cursor-pointer')
            
            ->structure(
                Element::span('wrapper')
                    ->attribute('size')
                        ->variant('3xs', 'size-4')
                        ->variant('2xs', 'size-4.5')
                        ->variant('xs', 'size-5')
                        ->variant('sm', 'size-6')
                        ->variant('md', 'size-7')
                        ->variant('lg', 'size-10')
                        ->variant('xl', 'size-14')
                        ->end()
                    ->classes('flex items-center justify-center [&>svg]:w-full [&>svg]:h-full')
                    ->children(
                        Element::fragment('content')->slot()
                    ),
                Element::div('badge')
                    ->classes('absolute -top-2 -right-2 z-10 leading-0')
                    ->propSlot('badge')
            )
            ->toConfigArray();
    }

    /**
     * Initialize the component.
     *
     * @param mixed ...$args
     * @return void
     */
    protected function initialize(...$args)
    {
        parent::initialize(...$args);
        
        $this->isInteractive = $this->element === 'button' || $this->element === 'a';
    }
}
