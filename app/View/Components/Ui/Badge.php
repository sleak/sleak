<?php

namespace App\View\Components\Ui;

use Sprout\View\Component as SproutComponent;
use Sprout\Component;
use Sprout\Node;

class Badge extends SproutComponent
{
    /**
     * Create the component instance.
     */
    public function __construct(
        /**
         * The badge element.
         *
         * @var string|null
         */
        public $element = null,

        /**
         * The badge size.
         *
         * @var string
         */
        public $size = 'md',

        /**
         * The badge theme color.
         *
         * @var string
         */
        public $themeColor = 'default',

        /**
         * The badge theme type: 'solid' (default) or 'light'.
         *
         * @var string
         */
        public $themeType = 'solid',

        /**
         * The badge pill style.
         *
         * @var bool
         */
        public bool $pill = false,

        /**
         * Whether the badge should be equilateral (same width and height).
         *
         * @var bool
         */
        public bool $equilateral = false,

        /**
         * The badge class.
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
        return Component::make('badge', tag: 'span')
            ->slot('content')
            ->classes('inline-flex items-center justify-center font-medium')
            ->match('pill')
                ->case(true)->classes('rounded-full')->end()
                ->case(false)->classes('rounded-md')->end()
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
            ->match('themeColor', 'themeType')
                ->case('primary', 'solid')->classes('bg-primary-500 text-white')->end()
                ->case('primary', 'light')->classes('bg-primary-100 text-black')->end()
                ->case('secondary', 'solid')->classes('bg-secondary-500 text-white')->end()
                ->case('secondary', 'light')->classes('bg-secondary-100 text-black')->end()
                ->case('warning', 'solid')->classes('bg-orange-500 text-white')->end()
                ->case('warning', 'light')->classes('bg-orange-100 text-black')->end()
                ->case('success', 'solid')->classes('bg-green-500 text-white')->end()
                ->case('success', 'light')->classes('bg-green-100 text-black')->end()
                ->case('danger', 'solid')->classes('bg-red-500 text-white')->end()
                ->case('danger', 'light')->classes('bg-red-100 text-black')->end()
                ->case('gray', 'solid')->classes('bg-gray-50 text-gray-900')->end()
                ->case('gray', 'light')->classes('bg-gray-50 text-gray-900')->end()
                ->case('current', 'solid')->classes('bg-current-500 text-white')->end()
                ->case('current', 'light')->classes('bg-current-100 text-black')->end()
                ->case('default', 'solid')->classes('bg-gray-800 text-white')->end()
                ->case('default', 'light')->classes('bg-gray-100 text-black')->end()
                ->end()
            ->children([
                Node::make('content')->fragment()->holdsDefaultSlot(),
            ])
            ->toSchema();
    }
}
