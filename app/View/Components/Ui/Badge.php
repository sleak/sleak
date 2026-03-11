<?php

namespace App\View\Components\Ui;

use App\Abstracts\BaseComponent;
use App\Dsl\Component;
use App\Dsl\Element;

class Badge extends BaseComponent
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
         * @var string
         */
        public $pill = 'false',

        /**
         * Whether the badge should be equilateral (same width and height).
         *
         * @var string
         */
        public $equilateral = 'false',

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
     * Initialize the component.
     *
     * @param mixed ...$args
     * @return void
     */
    protected function initialize(...$args)
    {
        parent::initialize(...$args);

        // Backward compat: normalize themeColor false/null to 'default'
        if ($this->themeColor === false || $this->themeColor === null) {
            $this->themeColor = 'default';
        }
    }

    /**
     * Compose component config (DSL configuration).
     *
     * @return array|null Component config array or null to use config file
     */
    public static function compose(): ?array
    {
        return Component::make('badge')
            ->meta(
                element: 'span',
                slot: 'content',
            )

            ->baseClasses(
                'inline-flex items-center justify-center font-medium'
            )

            ->attribute('pill')
                ->variant('true', 'rounded-full')
                ->variant('false', 'rounded-md')
                ->end()

            // Size x equilateral matrix (equilateral changes padding vs dimensions)
            ->matrix('equilateral', 'size')
                ->when('true')
                    ->and('xs', 'w-4 h-4 text-xs')
                    ->and('sm', 'w-5 h-5 text-xs')
                    ->and('md', 'w-6 h-6 text-sm')
                    ->and('lg', 'w-7 h-7 text-base')
                    ->and('xl', 'w-8 h-8 text-lg')
                ->when('false')
                    ->and('xs', 'px-1.5 py-0.3 text-xs')
                    ->and('sm', 'px-2 py-0.5 text-xs')
                    ->and('md', 'px-2.5 py-1 text-sm')
                    ->and('lg', 'px-3 py-1.5 text-base')
                    ->and('xl', 'px-3.5 py-2 text-lg')
                ->end()

            ->matrix('themeColor', 'themeType')
                ->when('primary')
                    ->and('solid', 'bg-primary-500 text-white')
                    ->and('light', 'bg-primary-100 text-black')
                ->when('secondary')
                    ->and('solid', 'bg-secondary-500 text-white')
                    ->and('light', 'bg-secondary-100 text-black')
                ->when('warning')
                    ->and('solid', 'bg-orange-500 text-white')
                    ->and('light', 'bg-orange-100 text-black')
                ->when('success')
                    ->and('solid', 'bg-green-500 text-white')
                    ->and('light', 'bg-green-100 text-black')
                ->when('danger')
                    ->and('solid', 'bg-red-500 text-white')
                    ->and('light', 'bg-red-100 text-black')
                ->when('gray')
                    ->and('solid', 'bg-gray-50 text-gray-900')
                    ->and('light', 'bg-gray-50 text-gray-900')
                ->when('current')
                    ->and('solid', 'bg-current-500 text-white')
                    ->and('light', 'bg-current-100 text-black')
                ->when('default')
                    ->and('solid', 'bg-gray-800 text-white')
                    ->and('light', 'bg-gray-100 text-black')
                ->end()

            ->structure(
                Element::fragment('content')
                    ->slot()
            )
            ->toConfigArray();
    }
}
