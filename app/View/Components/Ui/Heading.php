<?php

namespace App\View\Components\Ui;

use Sprout\View\Component as SproutComponent;
use Sprout\Component;

class Heading extends SproutComponent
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
    ) {
        $this->level = max(1, min(6, (int) $this->level));

        parent::__construct(...func_get_args());
    }

    /**
     * @return array<string, mixed>
     */
    public static function schema(): array
    {
        return Component::make('heading', tag: 'div')
            ->classes('font-semibold tracking-tight text-balance')
            ->match('level')
                ->unlessProp('size')
                ->case(1)->classes('text-6xl')->end()
                ->case(2)->classes('text-4xl')->end()
                ->case(3)->classes('text-3xl')->end()
                ->case(4)->classes('text-xl')->end()
                ->case(5)->classes('text-lg')->end()
                ->case(6)->classes('text-base')->end()
                ->end()
            ->match('size')
                ->case('xs')->classes('text-xs')->end()
                ->case('sm')->classes('text-sm')->end()
                ->case('md')->classes('text-base')->end()
                ->case('lg')->classes('text-lg')->end()
                ->case('xl')->classes('text-xl')->end()
                ->case('2xl')->classes('text-2xl')->end()
                ->case('3xl')->classes('text-3xl')->end()
                ->case('4xl')->classes('text-4xl')->end()
                ->case('5xl')->classes('text-5xl')->end()
                ->case('6xl')->classes('text-6xl')->end()
                ->case('7xl')->classes('text-7xl')->end()
                ->case('8xl')->classes('text-8xl')->end()
                ->case('9xl')->classes('text-9xl')->end()
                ->end()
            ->toSchema();
    }

    /**
     * @param mixed ...$args
     * @return void
     */
    protected function initialize(...$args): void
    {
        parent::initialize(...$args);

        if ($this->element === null) {
            $this->element = "h{$this->level}";
        }
    }
}
