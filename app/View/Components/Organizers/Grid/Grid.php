<?php

namespace App\View\Components\Organizers\Grid;

use Sleak\Parity\View\Component as ParityComponent;
use Sleak\Parity\Component;
use Sleak\Parity\Node;

class Grid extends ParityComponent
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
    ) {}

    /**
     * @return array<string, mixed>
     */
    public static function compose(): array
    {
        return Component::make('grid')
            ->classes('grid')
            ->preset('cols')
            ->preset('gap')
            ->preset('align')
            ->classes('list-none')->when('list')
            ->children([
                Node::make('content')->fragment()->slot(),
            ])
            ->toSchema();
    }

    protected function prepare(): void
    {
        $this->list = $this->element === 'ul';
    }
}
