<?php

namespace App\View\Components\Organizers;

use Sprout\View\Component as SproutComponent;
use Sprout\Component;
use Sprout\Node;

class Grid extends SproutComponent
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
     * @return array<string, mixed>
     */
    public static function schema(): array
    {
        return Component::make('grid')
            ->slot('content')
            ->classes('grid')
            ->includeCommon('cols')
            ->includeCommon('gap')
            ->includeCommon('align')
            ->classes('list-none')->when('list')
            ->children([
                Node::make('content')->fragment()->holdsDefaultSlot(),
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

        $this->list = $this->element === 'ul';
    }
}
