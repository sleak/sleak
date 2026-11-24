<?php

namespace App\View\Components\Ui;

use Sleak\Parity\Builders\ConditionBuilder;
use Sleak\Parity\View\Component as ParityComponent;
use Sleak\Parity\Component;
use Sleak\Parity\Node;

class Chip extends ParityComponent
{
    /**
     * Create the component instance.
     */
    public function __construct(
        /**
         * The chip element.
         *
         * @var string|null
         */
        public $element = null,

        /**
         * The chip size.
         *
         * @var string
         */
        public $size = 'md',

        /**
         * Brand color: neutral, primary, secondary, success, warning, or danger.
         *
         * @var string
         */
        public $color = 'neutral',

        /**
         * Visual weight: solid or soft.
         *
         * @var string
         */
        public $variant = 'solid',

        /**
         * The chip pill style.
         *
         * @var bool
         */
        public bool $pill = false,

        /**
         * Whether the chip should be equilateral (same width and height).
         *
         * @var bool
         */
        public bool $equilateral = false,

        /**
         * Show a dot in the text color before the label.
         *
         * @var bool
         */
        public bool $dot = false,

        /**
         * The chip class.
         *
         * @var string|false
         */
        public $class = false,

        /**
         * Whether the chip renders as a link or button.
         *
         * @var bool
         */
        public $isInteractive = false,
    ) {
        if ($this->equilateral) {
            $this->dot = false;
        }
    }

    /**
     * @return array<string, mixed>
     */
    public static function compose(): array
    {
        $schema = Component::make('chip', tag: 'span')
            ->classes('inline-flex items-center justify-center gap-compact font-medium')
            ->match('pill')
                ->case(true)->classes('rounded-pill')->end()
                ->case(false)->classes('rounded-subtle')->end()
                ->end()
            ->match('equilateral', 'size')
                ->case(true, 'xs')->classes('w-4 h-4 text-xs')->end()
                ->case(true, 'sm')->classes('w-5 h-5 text-xs')->end()
                ->case(true, 'md')->classes('w-6 h-6 text-sm')->end()
                ->case(true, 'lg')->classes('w-7 h-7 text-base')->end()
                ->case(true, 'xl')->classes('w-8 h-8 text-lg')->end()
                ->case(false, 'xs')->classes('px-1.5 py-0.3 text-xs')->end()
                ->case(false, 'sm')->classes('px-2 py-0.5 text-xs')->end()
                ->case(false, 'md')->classes('px-2.5 py-1 text-sm')->end()
                ->case(false, 'lg')->classes('px-3 py-1.5 text-base')->end()
                ->case(false, 'xl')->classes('px-3.5 py-2 text-lg')->end()
                ->end()
            ->match('color', 'variant')
                ->case('primary', 'solid')->classes('bg-brand-primary text-on-inverse')->end()
                ->case('primary', 'soft')->classes('bg-brand-primary-subtle text-contrast')->end()
                ->case('secondary', 'solid')->classes('bg-brand-secondary text-on-inverse')->end()
                ->case('secondary', 'soft')->classes('bg-brand-secondary-subtle text-contrast')->end()
                ->case('warning', 'solid')->classes('bg-brand-warning text-on-inverse')->end()
                ->case('warning', 'soft')->classes('bg-brand-warning-subtle text-contrast')->end()
                ->case('success', 'solid')->classes('bg-brand-success text-on-inverse')->end()
                ->case('success', 'soft')->classes('bg-brand-success-subtle text-contrast')->end()
                ->case('danger', 'solid')->classes('bg-brand-error text-on-inverse')->end()
                ->case('danger', 'soft')->classes('bg-brand-error-subtle text-contrast')->end()
                ->case('neutral', 'solid')->classes('bg-inverse text-on-inverse')->end()
                ->case('neutral', 'soft')->classes('bg-subtle text-contrast')->end()
                ->end()
            ->attr('type', 'button')->when('element', 'button')->end()
            ->classes('cursor-pointer')->when('isInteractive')
            ->attr('data-press', 'true')->when('isInteractive')->end()
            ->children([
                Node::make('dot', tag: 'span')
                    ->visible('dot')
                    ->classes('size-1.5 shrink-0 rounded-full bg-current')
                    ->attr('aria-hidden', 'true')->end(),
                Node::make('icon', tag: 'span')
                    ->classes('inline-flex shrink-0 text-current [&_svg]:size-[1em]')
                    ->slot('icon'),
                Node::make('content')->fragment()->slot(),
            ])
            ->toSchema();

        $schema['children']['dot']['hidden'] = ConditionBuilder::truthy('equilateral')->toArray();
        $schema['children']['icon']['hidden'] = ConditionBuilder::any([
            ConditionBuilder::truthy('dot'),
            ConditionBuilder::truthy('equilateral'),
        ]);

        return $schema;
    }

    protected function prepare(): void
    {
        $this->isInteractive = $this->element === 'button' || $this->element === 'a';
    }
}
