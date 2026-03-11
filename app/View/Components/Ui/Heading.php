<?php

namespace App\View\Components\Ui;

use App\Abstracts\BaseComponent;
use App\Dsl\Component;

class Heading extends BaseComponent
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
        // Ensure level is between 1 and 6
        $this->level = max(1, min(6, (int) $this->level));
        
        parent::__construct(...func_get_args());
    }

    /**
     * Compose component config (DSL configuration).
     * 
     * @return array|null Component config array or null to use config file
     */
    public static function compose(): ?array
    {   
        return Component::make('heading')
            ->meta(
                element: 'div',
            )
            ->baseClasses('font-semibold tracking-tight text-balance')

            ->attribute('level')
                ->conditional('size', '==', false)
                ->variant(1, 'text-6xl')
                ->variant(2, 'text-4xl')
                ->variant(3, 'text-3xl')
                ->variant(4, 'text-xl')
                ->variant(5, 'text-lg')
                ->variant(6, 'text-base')
                ->end()
            
            ->attribute('size')
                ->variant('xs', 'text-xs')
                ->variant('sm', 'text-sm')
                ->variant('md', 'text-base')
                ->variant('lg', 'text-lg')
                ->variant('xl', 'text-xl')
                ->variant('2xl', 'text-2xl')
                ->variant('3xl', 'text-3xl')
                ->variant('4xl', 'text-4xl')
                ->variant('5xl', 'text-5xl')
                ->variant('6xl', 'text-6xl')
                ->variant('7xl', 'text-7xl')
                ->variant('8xl', 'text-8xl')
                ->variant('9xl', 'text-9xl')
                ->end()

            ->toConfigArray();
    }

    /**
     * Initialize the component (called after config loading).
     * Set element dynamically based on level only if element is null.
     * This allows passing div or span for SEO-neutral headings.
     *
     * @param mixed ...$args
     * @return void
     */
    protected function initialize(...$args)
    {
        parent::initialize(...$args);
        
        if ($this->element === null) {
            $this->element = "h{$this->level}";
        }
    }
}