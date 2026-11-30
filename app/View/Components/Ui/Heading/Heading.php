<?php

namespace App\View\Components\Ui\Heading;

use Sleak\Parity\View\Component as ParityComponent;
use Sleak\Parity\Component;

class Heading extends ParityComponent
{
    /**
     * Create the component instance.
     */
    public function __construct(
        /**
         * The heading element
         *
         * @var string
         */
        public $element = null,

        /**
         * The heading level (1-6)
         *
         * @var int
         */
        public $level = 2,

        /**
         * The heading size
         *
         * @var string|false
         */
        public $size = false,

        /**
         * The heading class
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
        return Component::make('heading', tag: 'div')
            // No color class: heading.css colors headings from the heading-text role,
            // so a color change never needs saved heading blocks to be repaired.
            ->classes('font-semibold tracking-tight text-balance')
            ->match('level')
                ->unless('size')
                ->case(1)->classes('text-display-md')->end()
                ->case(2)->classes('text-heading-xl')->end()
                ->case(3)->classes('text-heading-lg')->end()
                ->case(4)->classes('text-heading-sm')->end()
                ->case(5)->classes('text-body')->end()
                ->case(6)->classes('text-interface')->end()
                ->end()
            ->match('size')
                ->case('caption')->classes('text-caption')->end()
                ->case('interface')->classes('text-interface')->end()
                ->case('body')->classes('text-body')->end()
                ->case('preamble')->classes('text-preamble')->end()
                ->case('heading-sm')->classes('text-heading-sm')->end()
                ->case('heading-md')->classes('text-heading-md')->end()
                ->case('heading-lg')->classes('text-heading-lg')->end()
                ->case('heading-xl')->classes('text-heading-xl')->end()
                ->case('display-sm')->classes('text-display-sm')->end()
                ->case('display-md')->classes('text-display-md')->end()
                ->case('display-lg')->classes('text-display-lg')->end()
                ->case('display-xl')->classes('text-display-xl')->end()
                ->case('display-2xl')->classes('text-display-2xl')->end()
                ->end()
            ->toSchema();
    }

    protected function prepare(): void
    {
        $this->level = max(1, min(6, (int) $this->level));

        if ($this->element === null) {
            $this->element = "h{$this->level}";
        }
    }
}
