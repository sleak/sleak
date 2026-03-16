<?php

namespace App\View\Components\Organizers;

use App\Abstracts\BaseComponent;
use App\Dsl\Component;
use App\Dsl\Element;

class Grid extends BaseComponent
{
    /**
     * Create the component instance.
     */
    public function __construct(
        /**
         * The grid root element.
         *
         * @var string|null
         */
        public $element = null,

        /**
         * The grid columns
         *
         * @var int|false
         */
        public $cols = 12,

        /**
         * The grid columns sm
         *
         * @var int|false
         */
        public $colsSm = false,

        /**
         * The grid columns md
         *
         * @var int|false
         */
        public $colsMd = false,

        /**
         * The grid columns lg
         *
         * @var int|false
         */
        public $colsLg = false,

        /**
         * The grid columns xl
         *
         * @var int|false
         */
        public $colsXl = false,

        /**
         * The grid gap
         *
         * @var int|false
         */
        public $gap = false,

        /**
         * The grid gap sm
         *
         * @var int|false
         */
        public $gapSm = false,

        /**
         * The grid gap md
         *
         * @var int|false
         */
        public $gapMd = false,

        /**
         * The grid gap lg
         *
         * @var int|false
         */
        public $gapLg = false,

        /**
         * The grid gap xl
         *
         * @var int|false
         */
        public $gapXl = false,

        /**
         * The grid align
         *
         * @var string|false
         */
        public $align = false,

        /**
         * The grid fluid
         *
         * @var bool
         */
        public $fluid = false,

        /**
         * The grid list
         *
         * @var string|false
         */
        public $list = false,

        /**
         * The grid class
         *
         * @var string|false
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
        return Component::make('grid')
            ->meta(element: 'div', slot: 'content')
            
            ->baseClasses('grid')

            ->includeCommon('cols')
            ->includeCommon('gap')
            ->includeCommon('align')

            ->when('list', 'list-none')

            ->structure(
                Element::fragment('content')->slot()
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
        
        $this->list = $this->element === 'ul';
    }
}

