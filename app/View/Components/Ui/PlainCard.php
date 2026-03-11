<?php

namespace App\View\Components\Ui;

use App\Abstracts\BaseComponent;
use App\Dsl\Component;
use App\Dsl\Element;

class PlainCard extends BaseComponent
{
    /**
     * Create the component instance.
     */
    public function __construct(
        /**
         * Wrapper element.
         *
         * @var string
         */
        public $element = null,

        /**
         * Theme color (background class mapping).
         *
         * @var string|null
         */
        public $themeColor = null,

        /**
         * Dark mode toggle.
         *
         * @var bool
         */
        public $dark = false,

        /**
         * Padding size.
         *
         * @var string
         */
        public $size = 'md',

        /**
         * Additional classes.
         *
         * @var string|null
         */
        public $class = null,

        /**
         * Whether to apply relative positioning. Set to false when using stretched links
         * that should reach outside the card to a parent container.
         *
         * @var bool
         */
        public $relative = true,
    ) {
        parent::__construct(...func_get_args());
    }

    /**
     * Compose component config (DSL).
     */
    public static function compose(): ?array
    {
        return Component::make('plain-card')
            ->meta(
                element: 'div',
                slot: 'inner',
            )

            ->baseClasses('rounded-xl overflow-hidden')

            ->attribute('relative')
                ->variant('true', 'relative')
                ->end()

            ->attribute('themeColor')
                ->variant('primary', 'bg-primary-100')
                ->variant('secondary', 'bg-secondary-100')
                ->variant('success', 'bg-green-100')
                ->variant('warning', 'bg-orange-100')
                ->variant('danger', 'bg-red-100')
                ->variant('info', 'bg-blue-100')
                ->variant('dark-gray', 'bg-gray-100 alternate')
                ->variant('gray', 'bg-gray-100 dark:bg-gray-200')
                ->end()

            ->attribute('size')
                ->variant('sm', 'p-6 lg:p-8')
                ->variant('md', 'p-8 lg:p-12')
                ->variant('lg', 'p-10 lg:p-14')
                ->end()

            ->structure(
                Element::div('inner')
                    ->classes('space-y-4 space-nested-y-4')
                    ->mapClasses('relative', [true => 'relative', false => ''])
                    ->dark()
                    ->slot()
            )
            ->toConfigArray();
    }
}
