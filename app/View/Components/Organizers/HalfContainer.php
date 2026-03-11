<?php

namespace App\View\Components\Organizers;

use App\Abstracts\BaseComponent;
use App\Dsl\Component;
use App\Dsl\Element;

class HalfContainer extends BaseComponent
{
    /**
     * Create the component instance.
     */
    public function __construct(
        /**
         * The half container element.
         *
         * @var string
         */
        public $element = null,

        /**
         * The container size
         *
         * @var string
         */
        public $size = '7xl',

        /**
         * The container alignment (left or right)
         *
         * @var string
         */
        public $align = 'left',

        /**
         * The container text align
         *
         * @var string
         */
        public $textAlign = false,

        /**
         * The container verticalSpacing
         *
         * @var int
         */
        public $verticalSpacing = 6,

        /**
         * The container noVerticalSpacing
         *
         * @var bool
         */
        public $noVerticalSpacing = false,

        /**
         * The container class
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
        return Component::make('half-container')
            ->meta(
                element: 'div',
                slot: 'content',
            )
            
            ->baseClasses('w-full px-4 md:px-6 lg:px-8 pt-7 pb-8 lg:pb-14 relative z-2')
            
            ->attribute('size')
                ->variant('xs', 'lg:max-w-[var(--container-half-xs)]')
                ->variant('sm', 'lg:max-w-[var(--container-half-sm)]')
                ->variant('md', 'lg:max-w-[var(--container-half-md)]')
                ->variant('lg', 'lg:max-w-[var(--container-half-lg)]')
                ->variant('xl', 'lg:max-w-[var(--container-half-xl)]')
                ->variant('2xl', 'lg:max-w-[var(--container-half-2xl)]')
                ->variant('3xl', 'lg:max-w-[var(--container-half-3xl)]')
                ->variant('4xl', 'lg:max-w-[var(--container-half-4xl)]')
                ->variant('5xl', 'lg:max-w-[var(--container-half-5xl)]')
                ->variant('6xl', 'lg:max-w-[var(--container-half-6xl)]')
                ->variant('7xl', 'lg:max-w-[var(--container-half-7xl)]')
                ->variant('8xl', 'lg:max-w-[var(--container-half-8xl)]')
                ->variant('9xl', 'lg:max-w-[var(--container-half-9xl)]')
                ->end()
            
            ->attribute('align')
                ->variant('left', 'lg:pr-15 lg:ml-auto lg:mr-0')
                ->variant('right', 'lg:pl-15 lg:mr-auto lg:ml-0')
                ->end()
            
            ->includeCommon('verticalSpacing')
                ->conditional('noVerticalSpacing', '!=', true)
                ->end()
                
            ->includeCommon('textAlign')
            
            ->structure(
                Element::fragment('content')->slot()
            )
            ->toConfigArray();
    }
}
