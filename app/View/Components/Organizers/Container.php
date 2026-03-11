<?php

namespace App\View\Components\Organizers;

use App\Abstracts\BaseComponent;
use App\Dsl\Component;
use App\Dsl\Element;

class Container extends BaseComponent
{
    /**
     * Create the component instance.
     */
    public function __construct(
        /**
         * The container element.
         *
         * @var string
         */
        public $element = null,

        /**
         * The container size
         *
         * @var string
         */
        public $size = '6xl',

        /**
         * The container verticalSpacing
         *
         * @var int
         */
        public $verticalSpacing = 4,

        /**
         * The container noVerticalSpacing
         *
         * @var bool
         */
        public $noVerticalSpacing = false,

        /**
         * The container noHorizontalPadding
         *
         * @var bool
         */
        public $noHorizontalPadding = false,

        /**
         * If the container is fluid
         *
         * @var bool
         */
        public $fluid = false,

        /**
         * The container text align
         *
         * @var string
         */
        public $textAlign = false,

        /**
         * The container justify
         *
         * @var string
         */
        public $justify = false,

        /**
         * The container vertical align
         *
         * @var string
         */
        public $align = false,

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
        return Component::make('container')
            ->meta(
                element: 'div',
                slot: 'content',
            )
            
            ->baseClasses('w-full mx-auto')
            
            ->includeCommon('containerSize')
                ->as('size')
                ->conditional('fluid', '!=', true)
                ->end()
                
            ->includeCommon('verticalSpacing')
                ->conditional('noVerticalSpacing', '!=', true)
                ->end()

            ->includeCommon('textAlign')
            ->includeCommon('justify', 'justify')
            ->includeCommon('verticalAlign', 'align')
            
            ->when('justify', 'flex')
            ->when('align', 'flex')
            ->when('justify', 'gap-4')
            ->when('align', 'gap-4')
            
            ->when()
                ->conditional('noHorizontalPadding', '!=', true)
                ->then('px-4 md:px-6 lg:px-8')
            
            ->structure(
                Element::fragment('content')->slot()
            )
            ->toConfigArray();
    }
}
