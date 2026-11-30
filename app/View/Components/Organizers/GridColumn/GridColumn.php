<?php

namespace App\View\Components\Organizers\GridColumn;

use Sleak\Parity\View\Component as ParityComponent;
use Sleak\Parity\Builders\ConditionBuilder;
use Sleak\Parity\Component;
use Sleak\Parity\Node;

class GridColumn extends ParityComponent
{
    /**
     * Create the component instance.
     */
    public function __construct(
        /**
         * The grid column root element.
         *
         * @var string|null
         */
        public $element = null,

        /**
         * The grid column size
         *
         * @var int|null
         */
        public $size = null,

        /**
         * The grid column size sm
         *
         * @var int|null
         */
        public $sizeSm = null,

        /**
         * The grid column size md
         *
         * @var int|null
         */
        public $sizeMd = null,

        /**
         * The grid column size lg
         *
         * @var int|null
         */
        public $sizeLg = null,

        /**
         * The grid column size xl
         *
         * @var int|null
         */
        public $sizeXl = null,

        /**
         * The grid column start
         *
         * @var int|null
         */
        public $start = null,

        /**
         * The grid column start sm
         *
         * @var int|null
         */
        public $startSm = null,

        /**
         * The grid column start md
         *
         * @var int|null
         */
        public $startMd = null,

        /**
         * The grid column start lg
         *
         * @var int|null
         */
        public $startLg = null,

        /**
         * The grid column start xl
         *
         * @var int|null
         */
        public $startXl = null,

        /**
         * The grid column order
         *
         * @var string|int|null
         */
        public $order = null,

        /**
         * The grid column order sm
         *
         * @var string|int|null
         */
        public $orderSm = null,

        /**
         * The grid column order md
         *
         * @var string|int|null
         */
        public $orderMd = null,

        /**
         * The grid column order lg
         *
         * @var string|int|null
         */
        public $orderLg = null,

        /**
         * The grid column order xl
         *
         * @var string|int|null
         */
        public $orderXl = null,

        /**
         * The grid column vertical spacing
         *
         * @var int
         */
        public $verticalSpacing = 'default',

        /**
         * The grid column no vertical spacing
         *
         * @var bool
         */
        public $noVerticalSpacing = false,

        /**
         * The grid column align
         *
         * @var string|false
         */
        public $align = false,

        /**
         * The grid column justify
         *
         * @var string|false
         */
        public $justify = false,

        /**
         * The grid column text align
         *
         * @var string|false
         */
        public $textAlign = false,

        /**
         * The grid column class
         *
         * @var string|false
         */
        public $class = false,

        /**
         * Apply position relative (adds CSS class relative)
         *
         * @var bool
         */
        public $relative = false,
    ) {}

    /**
     * @return array<string, mixed>
     */
    public static function compose(): array
    {
        return Component::make('grid-column')
            ->preset('gridSize', 'size')
            ->preset('start')
            ->preset('order')
            ->preset('verticalAlign', 'justify')
            ->preset('justify', 'align')
            ->preset('textAlign')
            ->classes('flex flex-col')->when('align')
            ->classes('flex flex-col')->when('justify')
            ->classes('relative')->when('relative', true)
            ->preset('verticalSpacing', condition: ConditionBuilder::notEquals('noVerticalSpacing', true)->toArray())
            ->children([
                Node::make('content')->fragment()->slot(),
            ])
            ->toSchema();
    }
}
