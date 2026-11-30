<?php

namespace App\View\Components\Organizers\CarouselSlide;

use Sleak\Parity\Component;
use Sleak\Parity\Node;
use Sleak\Parity\View\Component as ParityComponent;

class CarouselSlide extends ParityComponent
{
    /**
     * Create the component instance.
     */
    public function __construct(
        /**
         * The carousel slide root element.
         *
         * @var string
         */
        public $element = 'div',

        /**
         * The carousel slide size.
         *
         * @var int|string|null
         */
        public $size = null,

        /**
         * The carousel slide size sm.
         *
         * @var int|string|null
         */
        public $sizeSm = null,

        /**
         * The carousel slide size md.
         *
         * @var int|string|null
         */
        public $sizeMd = null,

        /**
         * The carousel slide size lg.
         *
         * @var int|string|null
         */
        public $sizeLg = null,

        /**
         * The carousel slide size xl.
         *
         * @var int|string|null
         */
        public $sizeXl = null,

        /**
         * Optional additional classes.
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
        return Component::make('carousel-slide', tag: 'div')
            ->classes('min-w-0 px-2')
            ->preset('slideSize', 'size')
            ->children([
                Node::make('content')->fragment()->slot(),
            ])
            ->toSchema();
    }
}
